<?php $role = $_SESSION['role'] ?? ''; $cur = basename($_SERVER['PHP_SELF']); ?>
<aside id="sidebar" class="sidebar">
  <div class="sidebar-brand p-3"><i class="bi bi-shop-window"></i> Franchise</div>
  <nav class="nav flex-column">
    <?php if ($role === 'franchisor'): ?>
      <a class="nav-link <?= $cur=='franchisor.php'?'active':'' ?>" href="<?= BASE_URL ?>/dashboard/franchisor.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a class="nav-link <?= $cur=='list.php' && strpos($_SERVER['PHP_SELF'],'outlets')!==false?'active':'' ?>" href="<?= BASE_URL ?>/outlets/list.php"><i class="bi bi-building"></i> All Outlets</a>
      <a class="nav-link <?= $cur=='analytics.php'?'active':'' ?>" href="<?= BASE_URL ?>/sales/analytics.php"><i class="bi bi-graph-up"></i> Sales Analytics</a>
      <a class="nav-link <?= $cur=='list.php' && strpos($_SERVER['PHP_SELF'],'compliance')!==false?'active':'' ?>" href="<?= BASE_URL ?>/compliance/list.php"><i class="bi bi-shield-check"></i> Compliance</a>
      <a class="nav-link <?= $cur=='list.php' && strpos($_SERVER['PHP_SELF'],'complaints')!==false?'active':'' ?>" href="<?= BASE_URL ?>/complaints/list.php"><i class="bi bi-chat-left-dots"></i> Complaints</a>
      <a class="nav-link <?= $cur=='monthly.php'?'active':'' ?>" href="<?= BASE_URL ?>/reports/monthly.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
      <a class="nav-link" href="<?= BASE_URL ?>/auth/register.php"><i class="bi bi-person-plus"></i> Add User</a>
    <?php else: ?>
      <a class="nav-link <?= $cur=='outlet.php'?'active':'' ?>" href="<?= BASE_URL ?>/dashboard/outlet.php"><i class="bi bi-speedometer2"></i> My Dashboard</a>
      <a class="nav-link <?= $cur=='entry.php'?'active':'' ?>" href="<?= BASE_URL ?>/sales/entry.php"><i class="bi bi-cash-coin"></i> Sales Entry</a>
      <a class="nav-link <?= $cur=='analytics.php'?'active':'' ?>" href="<?= BASE_URL ?>/sales/analytics.php"><i class="bi bi-graph-up"></i> Sales Analytics</a>
      <a class="nav-link" href="<?= BASE_URL ?>/compliance/list.php"><i class="bi bi-shield-check"></i> Compliance</a>
      <a class="nav-link" href="<?= BASE_URL ?>/complaints/list.php"><i class="bi bi-chat-left-dots"></i> Complaints</a>
      <a class="nav-link" href="<?= BASE_URL ?>/reports/monthly.php"><i class="bi bi-file-earmark-pdf"></i> My Report</a>
    <?php endif; ?>
    <a class="nav-link" href="<?= BASE_URL ?>/notifications/index.php"><i class="bi bi-bell"></i> Notifications</a>
  </nav>
</aside>
