<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
header('Content-Type: application/json');

function compute_health_score(PDO $pdo, int $outlet_id): array {
    // Sales score (0-40)
    $m = (int)date('n'); $y = (int)date('Y');
    $t = $pdo->prepare("SELECT target_sales,actual_sales FROM monthly_targets WHERE outlet_id=? AND month=? AND year=?");
    $t->execute([$outlet_id,$m,$y]); $tgt = $t->fetch();
    $target = (float)($tgt['target_sales'] ?? 1500000);
    $actual = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=$outlet_id AND MONTH(sale_date)=$m AND YEAR(sale_date)=$y")->fetchColumn();
    $sales_score = min(40, ($actual / max(1,$target)) * 40);

    // Compliance score (0-30)
    $tot = (int)$pdo->query("SELECT COUNT(*) FROM compliance_items WHERE outlet_id=$outlet_id")->fetchColumn();
    $val = (int)$pdo->query("SELECT COUNT(*) FROM compliance_items WHERE outlet_id=$outlet_id AND status='valid'")->fetchColumn();
    $compliance_score = $tot ? ($val/$tot)*30 : 30;

    // Complaint score (0-20)
    $tx = (int)$pdo->query("SELECT COALESCE(SUM(transaction_count),0) FROM sales WHERE outlet_id=$outlet_id AND sale_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY)")->fetchColumn();
    $cm = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE outlet_id=$outlet_id AND complaint_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY)")->fetchColumn();
    $rate = ($cm/max(1,$tx))*1000;
    $complaint_score = max(0, 20 - ($rate*2));

    $composite = $sales_score + $compliance_score + $complaint_score + 10;

    $st = $pdo->prepare("INSERT INTO health_scores (outlet_id,score_date,sales_score,compliance_score,complaint_score,composite_score)
        VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE sales_score=VALUES(sales_score),compliance_score=VALUES(compliance_score),
          complaint_score=VALUES(complaint_score),composite_score=VALUES(composite_score),computed_at=CURRENT_TIMESTAMP");
    $st->execute([$outlet_id,date('Y-m-d'),$sales_score,$compliance_score,$complaint_score,$composite]);

    return compact('sales_score','compliance_score','complaint_score','composite');
}

if (isset($_GET['outlet_id']) || isset($_POST['outlet_id'])) {
    $oid = (int)($_GET['outlet_id'] ?? $_POST['outlet_id']);
    echo json_encode(compute_health_score($pdo, $oid));
}
