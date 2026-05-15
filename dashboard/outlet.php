<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';

$outlet_id = $_SESSION['outlet_id'] ?? 0;
if (!$outlet_id && $_SESSION['role']==='franchisor') { header('Location: franchisor.php'); exit; }

$o = $pdo->prepare("SELECT * FROM outlets WHERE id=?"); $o->execute([$outlet_id]); $outlet = $o->fetch();
if (!$outlet) { die('Outlet not found.'); }

$todaySales = (float)$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=? AND sale_date=CURDATE()");
$todaySales->execute([$outlet_id]); $todaySales = (float)$todaySales->fetchColumn();

$mtd = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=? AND MONTH(sale_date)=MONTH(CURDATE()) AND YEAR(sale_date)=YEAR(CURDATE())");
$mtd->execute([$outlet_id]); $mtd = (float)$mtd->fetchColumn();

$avg = $pdo->prepare("SELECT COALESCE(AVG(daily),0) FROM (SELECT SUM(amount) daily FROM sales WHERE outlet_id=? GROUP BY sale_date) t");
$avg->execute([$outlet_id]); $avg = (float)$avg->fetchColumn();

$openComp = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE outlet_id=? AND status='open'"); $openComp->execute([$outlet_id]); $openComp = (int)$openComp->fetchColumn();

// Health score
$hs = $pdo->prepare("SELECT * FROM health_scores WHERE outlet_id=? ORDER BY score_date DESC LIMIT 1");
$hs->execute([$outlet_id]); $score = $hs->fetch();
$composite = $score['composite_score'] ?? 0;

// Rank
$rank = $pdo->query("SELECT * FROM (SELECT outlet_id, RANK() OVER (ORDER BY composite_score DESC) rk, COUNT(*) OVER () total FROM health_scores WHERE score_date=CURDATE()) t WHERE outlet_id=$outlet_id")->fetch();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="mb-0"><?= e($outlet['name']) ?></h2><small class="text-muted"><?= e($outlet['city']) ?>, <?= e($outlet['state']) ?></small></div>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/sales/entry.php"><i class="bi bi-plus-circle"></i> Add Sales</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-success bg-opacity-10 text-success"><i class="bi bi-cash"></i></div><h3><?= formatINR($todaySales) ?></h3><div class="label">Today's Sales</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-info bg-opacity-10 text-info"><i class="bi bi-calendar-month"></i></div><h3><?= formatINR($mtd) ?></h3><div class="label">Month-to-Date</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-bar-chart"></i></div><h3><?= formatINR($avg) ?></h3><div class="label">Daily Average</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-chat-dots"></i></div><h3><?= $openComp ?></h3><div class="label">Open Complaints</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-md-5">
      <div class="card p-3 text-center">
        <h5>FranchiseHealth Score</h5>
        <canvas id="gaugeChart" height="180"></canvas>
        <div class="mt-2">
          <span class="display-5 fw-bold <?= $composite>=70?'score-green':($composite>=40?'score-amber':'score-red') ?>"><?= round($composite,1) ?></span>
          <div class="text-muted small">out of 100</div>
        </div>
        <?php if($rank): ?>
          <div class="mt-3"><span class="badge bg-primary">Rank #<?= $rank['rk'] ?> of <?= $rank['total'] ?></span></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card p-3 mb-3">
        <h5>Recommendations</h5>
        <div id="recommendations">Loading…</div>
      </div>
      <div class="card p-3">
        <h5>Anomaly Status</h5>
        <div id="anomalyBox">Checking…</div>
      </div>
    </div>
  </div>
</main>
<script>
window.OUTLET_ID = <?= $outlet_id ?>;
document.addEventListener('DOMContentLoaded', function(){
  drawGauge('gaugeChart', <?= (float)$composite ?>);
  fetch('<?= BASE_URL ?>/api/recommendations.php?outlet_id=<?= $outlet_id ?>').then(r=>r.json()).then(rules=>{
    const c=document.getElementById('recommendations');
    if(!rules.length){c.innerHTML='<div class="text-muted small">No issues detected ✓</div>';return;}
    c.innerHTML=rules.map(r=>`<div class="alert alert-${r.severity} py-2 small mb-2">${r.message}</div>`).join('');
  });
  fetch('<?= BASE_URL ?>/api/anomaly_check.php?outlet_id=<?= $outlet_id ?>').then(r=>r.json()).then(a=>{
    const box=document.getElementById('anomalyBox');
    const sev = a.severity==='critical'?'danger':(a.severity==='warning'?'warning':'success');
    box.innerHTML=`<div class="alert alert-${sev} mb-0">Today: ₹${Number(a.today).toLocaleString('en-IN')} | 30-day avg: ₹${Number(a.mean).toFixed(0)} | Z=${a.z_score.toFixed(2)}σ — <strong>${a.severity.toUpperCase()}</strong></div>`;
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
