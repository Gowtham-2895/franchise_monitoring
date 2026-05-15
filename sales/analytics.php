<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';

$outlet_id = $_SESSION['outlet_id'];
if($_SESSION['role']==='franchisor'){
  $outlet_id = (int)($_GET['outlet_id'] ?? 0);
  if(!$outlet_id){ $first=$pdo->query("SELECT id FROM outlets LIMIT 1")->fetch(); $outlet_id=(int)$first['id']; }
}
$outlets = $pdo->query("SELECT id,name FROM outlets ORDER BY name")->fetchAll();

// Daily 30 days
$daily = $pdo->prepare("SELECT sale_date, SUM(amount) total FROM sales WHERE outlet_id=? AND sale_date>=DATE_SUB(CURDATE(),INTERVAL 30 DAY) GROUP BY sale_date ORDER BY sale_date");
$daily->execute([$outlet_id]); $daily=$daily->fetchAll();

// Day of week pie
$dow = $pdo->prepare("SELECT DAYOFWEEK(sale_date) d, SUM(amount) total FROM sales WHERE outlet_id=? GROUP BY d");
$dow->execute([$outlet_id]); $dow=$dow->fetchAll();

// Peak grid
$grid = $pdo->prepare("SELECT DAYOFWEEK(sale_date) dow, hour_of_day h, SUM(amount) total FROM sales WHERE outlet_id=? GROUP BY dow,h");
$grid->execute([$outlet_id]); $grid=$grid->fetchAll();

// Top 5 hours
$th = $pdo->prepare("SELECT hour_of_day h, AVG(amount) avg_amt FROM sales WHERE outlet_id=? GROUP BY h ORDER BY avg_amt DESC LIMIT 5");
$th->execute([$outlet_id]); $th=$th->fetchAll();

// Target vs actual (12 months)
$ta = $pdo->prepare("SELECT MONTH(sale_date) m, SUM(amount) actual FROM sales WHERE outlet_id=? GROUP BY m");
$ta->execute([$outlet_id]); $ta=$ta->fetchAll();

// Metrics
$today=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=$outlet_id AND sale_date=CURDATE()")->fetchColumn();
$mtd=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=$outlet_id AND MONTH(sale_date)=MONTH(CURDATE())")->fetchColumn();
$best=$pdo->query("SELECT sale_date, SUM(amount) t FROM sales WHERE outlet_id=$outlet_id AND MONTH(sale_date)=MONTH(CURDATE()) GROUP BY sale_date ORDER BY t DESC LIMIT 1")->fetch();
$avgD=(float)$pdo->query("SELECT AVG(t) FROM (SELECT SUM(amount) t FROM sales WHERE outlet_id=$outlet_id GROUP BY sale_date) x")->fetchColumn();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sales Analytics</h2>
    <?php if($_SESSION['role']==='franchisor'): ?>
    <form method="get"><select name="outlet_id" class="form-select" onchange="this.form.submit()">
      <?php foreach($outlets as $o): ?><option value="<?= $o['id'] ?>" <?= $o['id']==$outlet_id?'selected':'' ?>><?= e($o['name']) ?></option><?php endforeach; ?>
    </select></form>
    <?php endif; ?>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card metric-card"><div class="label">Today</div><h3><?= formatINR($today) ?></h3></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="label">Month-to-Date</div><h3><?= formatINR($mtd) ?></h3></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="label">Best Day</div><h3><?= formatINR($best['t'] ?? 0) ?></h3><small class="text-muted"><?= e($best['sale_date'] ?? '') ?></small></div></div>
    <div class="col-md-3"><div class="card metric-card"><div class="label">Daily Avg</div><h3><?= formatINR($avgD) ?></h3></div></div>
  </div>

  <div class="row g-3">
    <div class="col-md-8"><div class="card p-3"><h6>Daily Sales (last 30 days)</h6><canvas id="dailyChart" height="100"></canvas></div></div>
    <div class="col-md-4"><div class="card p-3"><h6>Sales by Day of Week</h6><canvas id="dowChart"></canvas></div></div>
    <div class="col-md-6"><div class="card p-3"><h6>Top Hours by Avg Sales</h6><canvas id="hoursChart"></canvas></div></div>
    <div class="col-md-6"><div class="card p-3"><h6>Target vs Actual (Monthly)</h6><canvas id="taChart"></canvas></div></div>
    <div class="col-12"><div class="card p-3"><h6>Peak Hour Heatmap (Day × Hour)</h6><div id="peakGrid"></div></div></div>
  </div>
</main>
<script>
const dailyData=<?= json_encode($daily) ?>;
const dowData=<?= json_encode($dow) ?>;
const hoursData=<?= json_encode($th) ?>;
const taData=<?= json_encode($ta) ?>;
const gridData=<?= json_encode($grid) ?>;
document.addEventListener('DOMContentLoaded',function(){
  drawDaily('dailyChart',dailyData);
  drawDow('dowChart',dowData);
  drawHours('hoursChart',hoursData);
  drawTargetActual('taChart',taData,1500000);
  renderPeakGrid('peakGrid',gridData);
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
