<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $oid = $_SESSION['role']==='franchisor' ? (int)$_POST['outlet_id'] : $_SESSION['outlet_id'];
  $st=$pdo->prepare("INSERT INTO compliance_items (outlet_id,item_name,category,expiry_date,status,notes) VALUES (?,?,?,?,'valid',?)");
  $st->execute([$oid,$_POST['item_name'],$_POST['category'],$_POST['expiry_date'],$_POST['notes']]);
  header('Location: list.php'); exit;
}
$outlets = $pdo->query("SELECT id,name FROM outlets ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2>Add Compliance Item</h2>
  <div class="card p-4" style="max-width:600px">
  <form method="post" class="row g-3">
    <?php if($_SESSION['role']==='franchisor'): ?>
    <div class="col-12"><label class="form-label">Outlet</label>
      <select class="form-select" name="outlet_id" required>
        <?php foreach($outlets as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['name']) ?></option><?php endforeach; ?>
      </select></div>
    <?php endif; ?>
    <div class="col-md-6"><label class="form-label">Item Name</label><input class="form-control" name="item_name" required></div>
    <div class="col-md-6"><label class="form-label">Category</label>
      <select class="form-select" name="category"><option>license</option><option>inspection</option><option>certification</option><option>hygiene</option></select></div>
    <div class="col-md-6"><label class="form-label">Expiry Date</label><input type="date" class="form-control" name="expiry_date" required></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
    <div class="col-12"><button class="btn btn-primary">Save</button></div>
  </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
