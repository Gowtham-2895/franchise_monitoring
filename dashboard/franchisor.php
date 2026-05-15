<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../role_check.php';

// Compute live aggregates
$totalOutlets = (int)$pdo->query("SELECT COUNT(*) FROM outlets WHERE status='active'")->fetchColumn();
$todaySales = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE sale_date=CURDATE()")->fetchColumn();
$monthSales = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE MONTH(sale_date)=MONTH(CURDATE()) AND YEAR(sale_date)=YEAR(CURDATE())")->fetchColumn();
$openComplaints = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status='open'")->fetchColumn();

// Ranked leaderboard
$leaderSql = "
SELECT o.id, o.name, o.city,
  COALESCE(h.composite_score,0) AS score,
  RANK() OVER (ORDER BY COALESCE(h.composite_score,0) DESC) AS rank_pos,
  ROUND(PERCENT_RANK() OVER (ORDER BY COALESCE(h.composite_score,0) DESC)*100) AS percentile
FROM outlets o
LEFT JOIN health_scores h ON h.outlet_id=o.id AND h.score_date=CURDATE()
WHERE o.status='active'
ORDER BY score DESC";
$ranked = $pdo->query($leaderSql)->fetchAll();
$top5 = array_slice($ranked, 0, 5);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2 class="mb-4">Franchisor Dashboard</h2>
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-building"></i></div><h3><?= $totalOutlets ?></h3><div class="label">Active Outlets</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-success bg-opacity-10 text-success"><i class="bi bi-cash"></i></div><h3><?= formatINR($todaySales) ?></h3><div class="label">Today's Sales</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-info bg-opacity-10 text-info"><i class="bi bi-graph-up"></i></div><h3><?= formatINR($monthSales) ?></h3><div class="label">Month-to-Date</div></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="metric-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-circle"></i></div><h3><?= $openComplaints ?></h3><div class="label">Open Complaints</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card p-3 mb-3">
        <h5>Geo Performance Heatmap</h5>
        <div id="map" style="height:400px"></div>
      </div>
      <div class="card p-3">
        <h5>All Outlets — Benchmarking</h5>
        <div class="table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Rank</th><th>Outlet</th><th>City</th><th>Score</th><th>Percentile</th><th></th></tr></thead>
          <tbody>
          <?php foreach($ranked as $r):
            $sc = (float)$r['score'];
            $cls = $sc>=70?'bg-score-green':($sc>=40?'bg-score-amber':'bg-score-red');
          ?>
            <tr>
              <td>#<?= $r['rank_pos'] ?></td>
              <td><?= e($r['name']) ?></td>
              <td><?= e($r['city']) ?></td>
              <td><span class="badge <?= $cls ?>"><?= round($sc,1) ?></span></td>
              <td><?= (int)$r['percentile'] ?>%</td>
              <td><a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/outlets/detail.php?id=<?= $r['id'] ?>">View</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card p-3 mb-3">
        <h5>🏆 Top 5 Leaderboard</h5>
        <?php foreach($top5 as $i=>$r):
          $rank = $i+1;
          $medal = $rank==1?'🥇':($rank==2?'🥈':($rank==3?'🥉':"#$rank"));
        ?>
          <div class="card leader-card rank-<?= $rank ?> p-2 mb-2">
            <div class="d-flex justify-content-between align-items-center">
              <div><span class="fs-5"><?= $medal ?></span> <strong><?= e($r['name']) ?></strong><br><small class="text-muted"><?= e($r['city']) ?></small></div>
              <div class="text-end"><strong><?= round($r['score'],1) ?></strong><br><small class="text-muted">score</small></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="card p-3">
        <h5>Recommendations</h5>
        <div id="recommendations">Loading…</div>
      </div>
    </div>
  </div>
</main>

<script>
window.GEO_API = '<?= BASE_URL ?>/api/geo_data.php';
window.REC_API = '<?= BASE_URL ?>/api/recommendations.php';
document.addEventListener('DOMContentLoaded', function(){
  // Map
  const map = L.map('map').setView([11.5, 78.0], 7);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(map);
  fetch(window.GEO_API).then(r=>r.json()).then(points=>{
    const heat = points.map(p=>[p.lat,p.lng,p.score/100]);
    L.heatLayer(heat,{radius:35,blur:25}).addTo(map);
    points.forEach(p=>{
      L.circleMarker([p.lat,p.lng],{radius:7,color:p.score>=70?'#198754':(p.score>=40?'#ffc107':'#dc3545'),fillOpacity:.8})
        .bindPopup(`<strong>${p.name}</strong><br>${p.city}<br>Score: ${p.score}`).addTo(map);
    });
  });
  // Recommendations
  fetch(window.REC_API).then(r=>r.json()).then(rules=>{
    const c = document.getElementById('recommendations');
    if(!rules.length){ c.innerHTML='<div class="text-muted small">All systems healthy ✓</div>'; return; }
    c.innerHTML = rules.slice(0,6).map(r=>`<div class="alert alert-${r.severity} py-2 small mb-2">${r.message}</div>`).join('');
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
