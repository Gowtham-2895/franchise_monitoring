<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $oid = $_SESSION['role']==='franchisor' ? (int)$_POST['outlet_id'] : $_SESSION['outlet_id'];
  $st=$pdo->prepare("INSERT INTO complaints (outlet_id,complaint_date,category,description,status) VALUES (?,?,?,?,?)");
  $st->execute([$oid,$_POST['complaint_date'],$_POST['category'],$_POST['description'],$_POST['status']]);
  header('Location: list.php'); exit;
}
$outlets=$pdo->query("SELECT id,name FROM outlets ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2>Add Complaint</h2>
  <div class="card p-4" style="max-width:600px">
  <form method="post" class="row g-3">
    <?php if($_SESSION['role']==='franchisor'): ?>
    <div class="col-12"><label class="form-label">Outlet</label>
      <select class="form-select" name="outlet_id" required>
        <?php foreach($outlets as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['name']) ?></option><?php endforeach; ?>
      </select></div>
    <?php endif; ?>
    <div class="col-md-6"><label class="form-label">Date</label><input type="date" class="form-control" name="complaint_date" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-6"><label class="form-label">Category</label>
      <select class="form-select" name="category"><option>service</option><option>quality</option><option>hygiene</option><option>staff</option><option>other</option></select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" required></textarea></div>
    <div class="col-12"><label class="form-label">Status</label>
      <select class="form-select" name="status"><option>open</option><option>resolved</option><option>escalated</option></select></div>
    <div class="col-12"><button class="btn btn-primary">Save</button></div>
  </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
