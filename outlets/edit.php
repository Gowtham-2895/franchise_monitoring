<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../role_check.php';
$id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$pdo->prepare("UPDATE outlets SET name=?,owner_name=?,city=?,state=?,lat=?,lng=?,phone=?,joined_date=?,status=? WHERE id=?");
  $stmt->execute([$_POST['name'],$_POST['owner_name'],$_POST['city'],$_POST['state'],$_POST['lat'],$_POST['lng'],$_POST['phone'],$_POST['joined_date'],$_POST['status'],$id]);
  header('Location: list.php'); exit;
}
$s=$pdo->prepare("SELECT * FROM outlets WHERE id=?"); $s->execute([$id]); $o=$s->fetch();
if(!$o) die('Not found');
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2>Edit Outlet</h2>
  <div class="card p-4" style="max-width:700px">
  <form method="post" class="row g-3">
    <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($o['name']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Owner</label><input class="form-control" name="owner_name" value="<?= e($o['owner_name']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" value="<?= e($o['city']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">State</label><input class="form-control" name="state" value="<?= e($o['state']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Lat</label><input class="form-control" name="lat" step="0.000001" value="<?= e($o['lat']) ?>"></div>
    <div class="col-md-4"><label class="form-label">Lng</label><input class="form-control" name="lng" step="0.000001" value="<?= e($o['lng']) ?>"></div>
    <div class="col-md-4"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($o['phone']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Joined</label><input type="date" class="form-control" name="joined_date" value="<?= e($o['joined_date']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Status</label>
      <select class="form-select" name="status">
        <?php foreach(['active','inactive','suspended'] as $s2): ?>
          <option <?= $o['status']==$s2?'selected':'' ?>><?= $s2 ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12"><button class="btn btn-primary">Save</button> <a href="list.php" class="btn btn-outline-secondary">Cancel</a></div>
  </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
