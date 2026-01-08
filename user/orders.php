<?php
$page_title = 'Orders';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

$uid = (int)$_SESSION['user']['id'];
$stmt = $conn->prepare('SELECT id, total_amount, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();

$orders = [];
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
      <h2 class="fw-bold mb-1">Order history</h2>
      <div class="text-muted">Track your recent purchases.</div>
    </div>
    <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/user/profile.php">Back to dashboard</a>
  </div>

  <div class="card shadow-soft p-4 mt-3">
    <?php if (count($orders) === 0): ?>
      <div class="text-muted">No orders yet.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Order</th>
              <th>Status</th>
              <th class="text-end">Total</th>
              <th class="text-end">Date</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td class="fw-semibold">#<?php echo (int)$o['id']; ?></td>
              <td>
                <span class="badge badge-soft"><?php echo htmlspecialchars($o['status']); ?></span>
              </td>
              <td class="text-end">$<?php echo number_format((float)$o['total_amount'], 2); ?></td>
              <td class="text-end text-muted small"><?php echo htmlspecialchars($o['created_at']); ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
