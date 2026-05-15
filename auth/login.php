<?php
require_once __DIR__ . '/../config.php';
session_start();
$error = '';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . ($_SESSION['role']==='franchisor'?'/dashboard/franchisor.php':'/dashboard/outlet.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['outlet_id'] = $user['outlet_id'];
            $_SESSION['name']      = $user['name'];
            header('Location: ' . BASE_URL . ($user['role']==='franchisor'?'/dashboard/franchisor.php':'/dashboard/outlet.php'));
            exit;
        }
        $error = 'Invalid email or password.';
    } else {
        $error = 'Please enter email and password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-body">
<div class="container-fluid vh-100">
  <div class="row h-100">
    <div class="col-md-5 d-none d-md-flex auth-left flex-column justify-content-center p-5 text-white">
      <h1 class="display-5 fw-bold"><i class="bi bi-shop-window"></i> <?= APP_NAME ?></h1>
      <p class="lead mt-3">Real-time franchise health, sales, compliance &amp; complaint intelligence.</p>
      <ul class="list-unstyled mt-4">
        <li class="mb-2"><i class="bi bi-check2-circle"></i> FranchiseHealth Score</li>
        <li class="mb-2"><i class="bi bi-check2-circle"></i> Sales Anomaly Detection</li>
        <li class="mb-2"><i class="bi bi-check2-circle"></i> Geo Performance Heatmap</li>
        <li class="mb-2"><i class="bi bi-check2-circle"></i> Action Recommendations</li>
      </ul>
    </div>
    <div class="col-md-7 d-flex align-items-center justify-content-center bg-white">
      <div style="max-width:400px;width:100%" class="p-4">
        <h3 class="fw-bold mb-1">Sign in</h3>
        <p class="text-muted">Welcome back. Enter your credentials.</p>
        <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>
          <button class="btn btn-primary w-100">Sign In</button>
        </form>
        <div class="alert alert-info mt-3 small">
          <strong>Demo logins (password: <code>password123</code>)</strong><br>
          Franchisor: admin@franchise.com<br>
          Outlet Owner: ramesh@franchise.com
        </div>
      </div>
    </div>
  </div>
</div>
</body></html>
