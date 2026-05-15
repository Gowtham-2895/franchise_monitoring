<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth_check.php';
$where = ''; $params=[];
if($_SESSION['role']==='outlet_owner'){ $where=" WHERE c.outlet_id=?"; $params[]=$_SESSION['outlet_id']; }
$sql = "SELECT c.*, o.name outlet_name FROM compliance_items c JOIN outlets o ON o.id=c.outlet_id $where ORDER BY c.expiry_date";
$st = $pdo->prepare($sql); $st->execute($params); $items=$st->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="main-content">
  <div class="d-flex justify-content-between mb-3">
    <h2>Compliance Items</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Item</a>
  </div>
  <div class="card p-3">
    <table class="table table-hover">
      <thead><tr><th>Outlet</th><th>Item</th><th>Category</th><th>Expiry</th><th>Days Left</th><th>Renewal Cycle</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach($items as $i):
        $days = floor((strtotime($i['expiry_date'])-time())/86400);
        $elapsed = max(0, 365-$days); $pct = min(100,max(0,($elapsed/365)*100));
        $cls=$days<0?'secondary':($days<7?'danger':($days<30?'warning':'success'));
        $label=$days<0?'Expired':"$days days";
      ?>
        <tr>
          <td><?= e($i['outlet_name']) ?></td>
          <td><?= e($i['item_name']) ?></td>
          <td><?= e($i['category']) ?></td>
          <td><?= e($i['expiry_date']) ?></td>
          <td><span class="badge bg-<?= $cls ?>"><?= $label ?></span></td>
          <td style="min-width:180px">
            <div class="progress" style="height:8px"><div class="progress-bar bg-<?= $cls ?>" style="width:<?= $pct ?>%"></div></div>
          </td>
          <td><span class="badge bg-<?= $i['status']=='valid'?'success':($i['status']=='expiring'?'warning':'danger') ?>"><?= $i['status'] ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
