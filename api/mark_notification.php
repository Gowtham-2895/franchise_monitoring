<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);
$id = (int)($body['id'] ?? 0);
if(!$id){ http_response_code(400); echo json_encode(['ok'=>false]); exit; }
$st = $pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
$st->execute([$id, $_SESSION['user_id']]);
echo json_encode(['ok'=>true]);
