<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
header('Content-Type: application/json');

function get_recommendations(PDO $pdo, ?int $outlet_id=null): array {
    $out = [];
    $where = $outlet_id ? "WHERE o.id=$outlet_id" : "WHERE o.status='active'";
    $outlets = $pdo->query("SELECT o.* FROM outlets o $where")->fetchAll();

    foreach ($outlets as $o) {
        $oid = (int)$o['id'];
        // Complaint velocity
        $tx = (int)$pdo->query("SELECT COALESCE(SUM(transaction_count),0) FROM sales WHERE outlet_id=$oid AND sale_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY)")->fetchColumn();
        $cm = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE outlet_id=$oid AND complaint_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY)")->fetchColumn();
        $velocity = round(($cm/max(1,$tx))*1000,2);
        if ($velocity > 5) {
            $out[] = ['severity'=>'danger','message'=>"[{$o['name']}] Complaint rate is {$velocity}/1000 txns. Schedule staff training."];
        }
        // Compliance expiring
        $st=$pdo->prepare("SELECT item_name,DATEDIFF(expiry_date,CURDATE()) d FROM compliance_items WHERE outlet_id=? AND DATEDIFF(expiry_date,CURDATE()) BETWEEN 0 AND 7");
        $st->execute([$oid]);
        foreach($st->fetchAll() as $c){
            $out[] = ['severity'=>'warning','message'=>"[{$o['name']}] {$c['item_name']} expires in {$c['d']} days. Renew immediately."];
        }
        // Sales score check
        $hs=$pdo->query("SELECT sales_score,composite_score FROM health_scores WHERE outlet_id=$oid AND score_date=CURDATE()")->fetch();
        if ($hs && $hs['sales_score'] < 20) {
            $out[] = ['severity'=>'warning','message'=>"[{$o['name']}] Sales are well below target. Consider a weekend promotional offer."];
        }
        // Score drop
        $prev=$pdo->query("SELECT composite_score FROM health_scores WHERE outlet_id=$oid AND score_date<CURDATE() ORDER BY score_date DESC LIMIT 1")->fetch();
        if ($hs && $prev && ($prev['composite_score']-$hs['composite_score'])>10){
            $drop=round($prev['composite_score']-$hs['composite_score'],1);
            $out[] = ['severity'=>'danger','message'=>"[{$o['name']}] Health score dropped {$drop} points. Review complaints."];
        }
        // Missing sales days
        $missing=(int)$pdo->query("SELECT 7 - COUNT(DISTINCT sale_date) FROM sales WHERE outlet_id=$oid AND sale_date>=DATE_SUB(CURDATE(),INTERVAL 7 DAY)")->fetchColumn();
        if ($missing>=2) {
            $out[] = ['severity'=>'info','message'=>"[{$o['name']}] Sales data missing for {$missing} days. Please update."];
        }
    }
    return $out;
}

$oid = isset($_GET['outlet_id']) ? (int)$_GET['outlet_id'] : null;
echo json_encode(get_recommendations($pdo, $oid));
