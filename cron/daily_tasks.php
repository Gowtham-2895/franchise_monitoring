<?php
// Run via: php cron/daily_tasks.php  (or schedule in crontab)
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../api/health_score.php';
require_once __DIR__ . '/../api/anomaly_check.php';
require_once __DIR__ . '/../api/recommendations.php';

$outlets = $pdo->query("SELECT id,name FROM outlets WHERE status='active'")->fetchAll();
$franchisor = $pdo->query("SELECT id FROM users WHERE role='franchisor' LIMIT 1")->fetch();
$frId = $franchisor['id'] ?? 1;

// 1. Health score
foreach($outlets as $o){
  compute_health_score($pdo, (int)$o['id']);
}

// 2. Anomaly
foreach($outlets as $o){
  $a = check_anomaly($pdo, (int)$o['id']);
  if ($a['severity']!=='normal') {
    $msg = "Anomaly at {$o['name']}: today ₹".number_format($a['today'])." vs avg ₹".number_format($a['mean'])." (Z={$a['z_score']}σ)";
    $st=$pdo->prepare("INSERT INTO notifications (user_id,outlet_id,type,message) VALUES (?,?,?,?)");
    $st->execute([$frId,$o['id'],'anomaly_alert',$msg]);
  }
}

// 3 & 4. Compliance status update + alerts
$pdo->exec("UPDATE compliance_items SET status='expired' WHERE expiry_date < CURDATE()");
$pdo->exec("UPDATE compliance_items SET status='expiring' WHERE expiry_date >= CURDATE() AND DATEDIFF(expiry_date,CURDATE())<=30 AND status<>'expired'");
$pdo->exec("UPDATE compliance_items SET status='valid' WHERE DATEDIFF(expiry_date,CURDATE())>30");
$ex = $pdo->query("SELECT ci.*, o.name oname FROM compliance_items ci JOIN outlets o ON o.id=ci.outlet_id WHERE DATEDIFF(ci.expiry_date,CURDATE()) BETWEEN 0 AND 7")->fetchAll();
foreach($ex as $c){
  $msg = "{$c['oname']}: {$c['item_name']} expires in ".(int)((strtotime($c['expiry_date'])-time())/86400)." days. Renew immediately.";
  $st=$pdo->prepare("INSERT INTO notifications (user_id,outlet_id,type,message) VALUES (?,?,'compliance_alert',?)");
  $st->execute([$frId,$c['outlet_id'],$msg]);
}

// 5. Recommendations
$recs = get_recommendations($pdo, null);
foreach($recs as $r){
  $st=$pdo->prepare("INSERT INTO notifications (user_id,outlet_id,type,message) VALUES (?,NULL,'recommendation',?)");
  $st->execute([$frId,$r['message']]);
}

echo "Daily tasks completed: " . date('Y-m-d H:i:s') . "\n";
