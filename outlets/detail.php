<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT * FROM outlets WHERE id=?"); $s->execute([$id]); $o=$s->fetch();
if(!$o) die('Outlet not found.');
$h=$pdo->prepare("SELECT * FROM health_scores WHERE outlet_id=? ORDER BY score_date DESC LIMIT 1"); $h->execute([$id]); $hs=$h->fetch();
$comps=$pdo->prepare("SELECT * FROM compliance_items WHERE outlet_id=?"); $comps->execute([$id]); $comps=$comps->fetchAll();
$compl=$pdo->prepare("SELECT * FROM complaints WHERE outlet_id=? ORDER BY complaint_date DESC LIMIT 10"); $compl->execute([$id]); $compl=$compl->fetchAll();
$score = $hs['composite_score'] ?? 0;

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2><?= e($o['name']) ?></h2>
  <p class="text-muted"><?= e($o['city']) ?>, <?= e($o['state']) ?> | Owner: <?= e($o['owner_name']) ?> | <?= e($o['phone']) ?></p>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card p-3 text-center">
        <h6>Health Score</h6>
        <canvas id="gaugeChart" height="160"></canvas>
        <div class="display-6 fw-bold <?= $score>=70?'score-green':($score>=40?'score-amber':'score-red') ?>"><?= round($score,1) ?></div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card p-3">
        <h6>Compliance Items</h6>
        <table class="table table-sm">
          <thead><tr><th>Item</th><th>Category</th><th>Expiry</th><th>Status</th></tr></thead>
          <tbody><?php foreach($comps as $c):
            $days = floor((strtotime($c['expiry_date'])-time())/86400);
            $b = $days<0?'secondary':($days<7?'danger':($days<30?'warning':'success'));
          ?>
            <tr><td><?= e($c['item_name']) ?></td><td><?= e($c['category']) ?></td><td><?= e($c['expiry_date']) ?></td>
              <td><span class="badge bg-<?= $b ?>"><?= $days<0?'Expired':"$days days" ?></span></td></tr>
          <?php endforeach; ?></tbody>
        </table>
      </div>
    </div>
    <div class="col-12">
      <div class="card p-3">
        <h6>Recent Complaints</h6>
        <table class="table table-sm">
          <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Status</th></tr></thead>
          <tbody><?php foreach($compl as $cm): ?>
            <tr><td><?= e($cm['complaint_date']) ?></td><td><?= e($cm['category']) ?></td><td><?= e($cm['description']) ?></td>
              <td><span class="badge bg-<?= $cm['status']=='resolved'?'success':($cm['status']=='escalated'?'danger':'warning') ?>"><?= $cm['status'] ?></span></td></tr>
          <?php endforeach; ?></tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<script>
document.addEventListener('DOMContentLoaded',()=>drawGauge('gaugeChart',<?= (float)$score ?>));
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
