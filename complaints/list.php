<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
$where=''; $params=[];
if($_SESSION['role']==='outlet_owner'){ $where=" WHERE c.outlet_id=?"; $params[]=$_SESSION['outlet_id']; }
$sql="SELECT c.*, o.name outlet_name FROM complaints c JOIN outlets o ON o.id=c.outlet_id $where ORDER BY c.complaint_date DESC";
$st=$pdo->prepare($sql); $st->execute($params); $rows=$st->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between mb-3">
    <h2>Complaints</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Complaint</a>
  </div>
  <div class="card p-3">
    <table class="table table-hover">
      <thead><tr><th>Date</th><th>Outlet</th><th>Category</th><th>Description</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= e($r['complaint_date']) ?></td>
          <td><?= e($r['outlet_name']) ?></td>
          <td><?= e($r['category']) ?></td>
          <td><?= e($r['description']) ?></td>
          <td><span class="badge bg-<?= $r['status']=='resolved'?'success':($r['status']=='escalated'?'danger':'warning') ?>"><?= $r['status'] ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
