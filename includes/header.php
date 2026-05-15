<?php
$unread = 0;
if (isset($_SESSION['user_id'])) {
    $s = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $s->execute([$_SESSION['user_id']]); $unread = (int)$s->fetchColumn();
    $r = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
    $r->execute([$_SESSION['user_id']]); $recent = $r->fetchAll();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="topbar d-flex align-items-center justify-content-between px-3">
  <button class="btn btn-link text-white d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list fs-4"></i></button>
  <div class="fw-bold"><i class="bi bi-shop-window"></i> <?= APP_NAME ?></div>
  <div class="d-flex align-items-center gap-3">
    <div class="dropdown">
      <a class="text-white position-relative" data-bs-toggle="dropdown" href="#">
        <i class="bi bi-bell fs-5"></i>
        <?php if($unread): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $unread ?></span><?php endif; ?>
      </a>
      <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width:320px">
        <li class="px-2 fw-bold">Notifications</li><li><hr class="dropdown-divider"></li>
        <?php if(empty($recent)): ?><li class="text-muted px-2 small">No notifications</li><?php endif; ?>
        <?php foreach(($recent ?? []) as $n): ?>
          <li class="px-2 py-1 small <?= $n['is_read']?'text-muted':'fw-semibold' ?>">
            <i class="bi bi-circle-fill" style="font-size:.5rem;color:<?= $n['is_read']?'#ccc':'#dc3545' ?>"></i>
            <?= e(mb_strimwidth($n['message'],0,80,'...')) ?>
          </li>
        <?php endforeach; ?>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item small" href="<?= BASE_URL ?>/notifications/index.php">View all</a></li>
      </ul>
    </div>
    <div class="dropdown">
      <a class="text-white d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
        <div class="avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'U',0,1)) ?></div>
        <span class="d-none d-sm-inline"><?= e($_SESSION['name'] ?? '') ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><span class="dropdown-item-text small text-muted"><?= e($_SESSION['role'] ?? '') ?></span></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
