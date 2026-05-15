<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
header('Content-Type: application/json');

$rows = $pdo->query("
SELECT o.id,o.name,o.city,o.lat,o.lng, COALESCE(h.composite_score,0) score
FROM outlets o
LEFT JOIN health_scores h ON h.outlet_id=o.id AND h.score_date=CURDATE()
WHERE o.status='active'")->fetchAll();

$out = array_map(function($r){
  return ['lat'=>(float)$r['lat'],'lng'=>(float)$r['lng'],'score'=>round((float)$r['score'],1),'name'=>$r['name'],'city'=>$r['city']];
}, $rows);
echo json_encode($out);
