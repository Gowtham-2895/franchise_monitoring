<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';

$outlet_id = $_SESSION['outlet_id'];
if($_SESSION['role']==='franchisor'){
  $outlet_id = (int)($_GET['outlet_id'] ?? 0);
  if(!$outlet_id){ $first=$pdo->query("SELECT id FROM outlets LIMIT 1")->fetch(); $outlet_id=(int)$first['id']; }
}
$o = $pdo->prepare("SELECT * FROM outlets WHERE id=?"); $o->execute([$outlet_id]); $outlet=$o->fetch();
$h=$pdo->prepare("SELECT * FROM health_scores WHERE outlet_id=? ORDER BY score_date DESC LIMIT 1"); $h->execute([$outlet_id]); $hs=$h->fetch();
$comps=$pdo->prepare("SELECT * FROM compliance_items WHERE outlet_id=?"); $comps->execute([$outlet_id]); $comps=$comps->fetchAll();
$compl=$pdo->prepare("SELECT * FROM complaints WHERE outlet_id=? AND MONTH(complaint_date)=MONTH(CURDATE())"); $compl->execute([$outlet_id]); $compl=$compl->fetchAll();
$mtd=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM sales WHERE outlet_id=? AND MONTH(sale_date)=MONTH(CURDATE())"); $mtd->execute([$outlet_id]); $mtd=(float)$mtd->fetchColumn();

$reportData = [
  'outlet'=>$outlet, 'score'=>$hs, 'compliance'=>$comps, 'complaints'=>$compl,
  'mtd'=>$mtd, 'month'=>date('F Y'), 'generated'=>date('Y-m-d H:i'),
];
$outlets = $pdo->query("SELECT id,name FROM outlets ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between mb-3">
    <h2>Monthly Report — <?= e($outlet['name']) ?></h2>
    <div class="d-flex gap-2">
      <?php if($_SESSION['role']==='franchisor'): ?>
      <form method="get"><select name="outlet_id" class="form-select" onchange="this.form.submit()">
        <?php foreach($outlets as $oo): ?><option value="<?= $oo['id'] ?>" <?= $oo['id']==$outlet_id?'selected':'' ?>><?= e($oo['name']) ?></option><?php endforeach; ?>
      </select></form>
      <?php endif; ?>
      <button class="btn btn-primary" onclick="generatePDF()"><i class="bi bi-download"></i> Download PDF</button>
    </div>
  </div>

  <div id="reportContent" class="card p-4">
    <h3>Spice Junction — <?= e($outlet['name']) ?></h3>
    <p class="text-muted">Period: <?= e($reportData['month']) ?> · Generated: <?= e($reportData['generated']) ?></p>
    <hr>
    <h5>Performance Summary</h5>
    <ul>
      <li>Composite Health Score: <strong><?= round($hs['composite_score'] ?? 0,1) ?>/100</strong></li>
      <li>Month-to-Date Sales: <strong><?= formatINR($mtd) ?></strong></li>
      <li>Complaints This Month: <strong><?= count($compl) ?></strong></li>
      <li>Compliance Items: <strong><?= count($comps) ?></strong></li>
    </ul>
    <h5 class="mt-3">Compliance Status</h5>
    <table class="table table-sm table-bordered">
      <thead><tr><th>Item</th><th>Category</th><th>Expiry</th><th>Status</th></tr></thead>
      <tbody><?php foreach($comps as $c): ?>
        <tr><td><?= e($c['item_name']) ?></td><td><?= e($c['category']) ?></td><td><?= e($c['expiry_date']) ?></td><td><?= e($c['status']) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table>
    <h5 class="mt-3">Complaints This Month</h5>
    <table class="table table-sm table-bordered">
      <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Status</th></tr></thead>
      <tbody><?php foreach($compl as $c): ?>
        <tr><td><?= e($c['complaint_date']) ?></td><td><?= e($c['category']) ?></td><td><?= e($c['description']) ?></td><td><?= e($c['status']) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table>
  </div>
</main>
<script>
const reportData = <?= json_encode($reportData) ?>;
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
