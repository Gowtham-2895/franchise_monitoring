<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../role_check.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$pdo->prepare("INSERT INTO outlets (name,owner_name,city,state,lat,lng,phone,joined_date,status) VALUES (?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$_POST['name'],$_POST['owner_name'],$_POST['city'],$_POST['state'],$_POST['lat'],$_POST['lng'],$_POST['phone'],$_POST['joined_date'],$_POST['status']]);
  header('Location: list.php'); exit;
}
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2>Add Outlet</h2>
  <div class="card p-4" style="max-width:700px">
  <form method="post" class="row g-3">
    <div class="col-md-6"><label class="form-label">Outlet Name</label><input class="form-control" name="name" required></div>
    <div class="col-md-6"><label class="form-label">Owner</label><input class="form-control" name="owner_name" required></div>
    <div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" required></div>
    <div class="col-md-6"><label class="form-label">State</label><input class="form-control" name="state" required></div>
    <div class="col-md-4"><label class="form-label">Latitude</label><input class="form-control" name="lat" step="0.000001" required></div>
    <div class="col-md-4"><label class="form-label">Longitude</label><input class="form-control" name="lng" step="0.000001" required></div>
    <div class="col-md-4"><label class="form-label">Phone</label><input class="form-control" name="phone"></div>
    <div class="col-md-6"><label class="form-label">Joined Date</label><input type="date" class="form-control" name="joined_date"></div>
    <div class="col-md-6"><label class="form-label">Status</label>
      <select class="form-select" name="status"><option value="active">Active</option><option value="inactive">Inactive</option><option value="suspended">Suspended</option></select>
    </div>
    <div class="col-12"><button class="btn btn-primary">Create Outlet</button> <a href="list.php" class="btn btn-outline-secondary">Cancel</a></div>
  </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
