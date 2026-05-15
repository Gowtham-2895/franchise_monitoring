<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
$msg='';
$outlet_id = $_SESSION['outlet_id'];
if($_SESSION['role']==='franchisor' && isset($_POST['outlet_id'])) $outlet_id=(int)$_POST['outlet_id'];

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['amount'])){
  $oid = $_SESSION['role']==='franchisor' ? (int)$_POST['outlet_id'] : $_SESSION['outlet_id'];
  $stmt=$pdo->prepare("INSERT INTO sales (outlet_id,sale_date,amount,transaction_count,hour_of_day) VALUES (?,?,?,?,?)");
  $stmt->execute([$oid,$_POST['sale_date'],$_POST['amount'],$_POST['transaction_count'],$_POST['hour_of_day']]);
  $msg='<div class="alert alert-success">Sales record added.</div>';
}
$outlets = $pdo->query("SELECT id,name FROM outlets ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2>Daily Sales Entry</h2>
  <?= $msg ?>
  <div class="card p-4" style="max-width:600px">
  <form method="post" class="row g-3">
    <?php if($_SESSION['role']==='franchisor'): ?>
    <div class="col-12"><label class="form-label">Outlet</label>
      <select class="form-select" name="outlet_id" required>
        <option value="">--</option>
        <?php foreach($outlets as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>
    <div class="col-md-6"><label class="form-label">Date</label><input type="date" class="form-control" name="sale_date" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-6"><label class="form-label">Hour (0-23)</label><input type="number" class="form-control" name="hour_of_day" min="0" max="23" value="12" required></div>
    <div class="col-md-6"><label class="form-label">Amount (₹)</label><input type="number" step="0.01" class="form-control" name="amount" required></div>
    <div class="col-md-6"><label class="form-label">Transactions</label><input type="number" class="form-control" name="transaction_count" required></div>
    <div class="col-12"><button class="btn btn-primary">Save</button></div>
  </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
