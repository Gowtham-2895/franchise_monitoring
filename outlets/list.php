<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../role_check.php';

$outlets = $pdo->query("
SELECT o.*, COALESCE(h.composite_score,0) score
FROM outlets o
LEFT JOIN health_scores h ON h.outlet_id=o.id AND h.score_date=CURDATE()
ORDER BY o.name")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between mb-3">
    <h2>All Outlets</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Outlet</a>
  </div>
  <div class="card p-3">
    <div class="table-responsive">
    <table class="table table-hover">
      <thead><tr><th>Name</th><th>Owner</th><th>City</th><th>Phone</th><th>Status</th><th>Score</th><th></th></tr></thead>
      <tbody>
      <?php foreach($outlets as $o):
        $sc=(float)$o['score'];
        $cls=$sc>=70?'bg-score-green':($sc>=40?'bg-score-amber':'bg-score-red');
      ?>
        <tr>
          <td><?= e($o['name']) ?></td><td><?= e($o['owner_name']) ?></td><td><?= e($o['city']) ?></td>
          <td><?= e($o['phone']) ?></td>
          <td><span class="badge bg-<?= $o['status']=='active'?'success':'secondary' ?>"><?= $o['status'] ?></span></td>
          <td><span class="badge <?= $cls ?>"><?= round($sc,1) ?></span></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= $o['id'] ?>">View</a>
            <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= $o['id'] ?>">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
