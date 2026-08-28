<aside class="sidebar p-3">
  <h4 class="text-white mb-4"><i class="fa-solid fa-print"></i> Amelie Prints</h4>
  <a href="<?= BASE_URL ?>/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
  <a href="<?= BASE_URL ?>/modules/orders/index.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
  <a href="<?= BASE_URL ?>/modules/inventory/index.php"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
  <a href="<?= BASE_URL ?>/modules/production/index.php"><i class="fa-solid fa-gears"></i> Production</a>
  <a href="<?= BASE_URL ?>/modules/customers/index.php"><i class="fa-solid fa-users"></i> Customers</a>
  <?php if (has_role(['Admin','Manager'])): ?>
  <a href="<?= BASE_URL ?>/modules/finance/index.php"><i class="fa-solid fa-coins"></i> Finance</a>
  <a href="<?= BASE_URL ?>/modules/reports/index.php"><i class="fa-solid fa-chart-column"></i> Reports</a>
  <?php endif; ?>
  <?php if (has_role(['Admin','Manager'])): ?>
  <a href="<?= BASE_URL ?>/modules/users/index.php"><i class="fa-solid fa-user-shield"></i> Users</a>
  <?php endif; ?>
</aside>
