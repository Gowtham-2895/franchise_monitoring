<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
header('Content-Type: application/json');

function check_anomaly(PDO $pdo, int $outlet_id): array {
    $st = $pdo->prepare("SELECT sale_date, SUM(amount) total FROM sales WHERE outlet_id=? AND sale_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY) AND sale_date<CURDATE() GROUP BY sale_date");
    $st->execute([$outlet_id]); $rows = $st->fetchAll();
    $amounts = array_map(fn($r)=>(float)$r['total'], $rows);
    $n = count($amounts);
    $mean = $n ? array_sum($amounts)/$n : 0;
    $std  = $n>1 ? sqrt(array_sum(array_map(fn($x)=>($x-$mean)**2,$amounts))/$n) : 1;
    $today = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=$outlet_id AND sale_date=CURDATE()")->fetchColumn();
    $z = ($today - $mean) / max(1,$std);
    $sev = abs($z)>3 ? 'critical' : (abs($z)>2 ? 'warning' : 'normal');
    return ['z_score'=>round($z,2),'mean'=>round($mean,2),'today'=>round($today,2),'severity'=>$sev];
}

$oid = (int)($_GET['outlet_id'] ?? $_POST['outlet_id'] ?? $_SESSION['outlet_id']);
echo json_encode(check_anomaly($pdo, $oid));
