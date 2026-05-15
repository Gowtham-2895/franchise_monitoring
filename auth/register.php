<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../role_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); $email = trim($_POST['email']);
    $password = $_POST['password']; $outlet_id = (int)$_POST['outlet_id'];
    if ($name && $email && $password && $outlet_id) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role,outlet_id) VALUES (?,?,?,'outlet_owner',?)");
            $stmt->execute([$name,$email,$hash,$outlet_id]);
            $msg = '<div class="alert alert-success">User created successfully.</div>';
        } catch (PDOException $e) {
            $msg = '<div class="alert alert-danger">Error: '.e($e->getMessage()).'</div>';
        }
    }
}
$outlets = $pdo->query("SELECT id,name,city FROM outlets ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <h2 class="mb-4">Register Outlet Owner</h2>
  <?= $msg ?>
  <div class="card p-4" style="max-width:600px">
    <form method="post">
      <div class="mb-3"><label class="form-label">Full Name</label><input class="form-control" name="name" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
      <div class="mb-3"><label class="form-label">Assign Outlet</label>
        <select class="form-select" name="outlet_id" required>
          <option value="">-- Select --</option>
          <?php foreach($outlets as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['name']) ?> (<?= e($o['city']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-primary">Create Account</button>
    </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
