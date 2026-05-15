<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['mark_all'])){
  $st=$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?"); $st->execute([$_SESSION['user_id']]);
  header('Location: index.php'); exit;
}
$st=$pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100");
$st->execute([$_SESSION['user_id']]); $rows=$st->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between mb-3">
    <h2>Notifications</h2>
    <form method="post"><button name="mark_all" class="btn btn-outline-secondary">Mark all read</button></form>
  </div>
  <div class="card p-3">
    <?php if(empty($rows)): ?><p class="text-muted">No notifications.</p><?php endif; ?>
    <ul class="list-group list-group-flush">
    <?php foreach($rows as $n):
      $icon = ['compliance_alert'=>'bi-shield-exclamation','anomaly_alert'=>'bi-graph-down','score_drop'=>'bi-arrow-down-circle','recommendation'=>'bi-lightbulb'][$n['type']] ?? 'bi-bell';
    ?>
      <li class="list-group-item d-flex align-items-start gap-3 <?= $n['is_read']?'text-muted':'fw-semibold' ?>"
          onclick="markRead(<?= $n['id'] ?>,this)" style="cursor:pointer">
        <i class="bi <?= $icon ?> fs-4"></i>
        <div class="flex-grow-1"><?= e($n['message']) ?><br><small class="text-muted"><?= e($n['created_at']) ?></small></div>
      </li>
    <?php endforeach; ?>
    </ul>
  </div>
</main>
<script>
function markRead(id,el){
  fetch('<?= BASE_URL ?>/api/mark_notification.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})})
    .then(()=>{el.classList.remove('fw-semibold');el.classList.add('text-muted');});
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
