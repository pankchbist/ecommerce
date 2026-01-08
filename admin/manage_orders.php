<?php
$page_title = 'Manage Orders';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$res = $conn->query('SELECT o.id, o.total_amount, o.status, o.created_at, u.name AS user_name, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC');
$orders = [];
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Orders</h2>
    <div class="text-muted">View and update order status.</div>
  </div>
</div>

<div class="card shadow-soft p-4">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Order</th>
          <th>User</th>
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
            <div class="fw-semibold"><?php echo htmlspecialchars($o['user_name']); ?></div>
            <div class="text-muted small"><?php echo htmlspecialchars($o['email']); ?></div>
          </td>
          <td>
            <form method="post" action="/ecommerce/admin_actions.php" class="d-flex gap-2 align-items-center">
              <input type="hidden" name="action" value="order_update_status" />
              <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>" />
              <select class="form-select form-select-sm" name="status" style="max-width: 160px;">
                <?php foreach (['pending','shipped','delivered'] as $st): ?>
                  <option value="<?php echo $st; ?>" <?php echo $o['status']===$st?'selected':''; ?>><?php echo ucfirst($st); ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-outline-primary btn-rounded btn-sm" type="submit">Save</button>
            </form>
          </td>
          <td class="text-end">$<?php echo number_format((float)$o['total_amount'], 2); ?></td>
          <td class="text-end text-muted small"><?php echo htmlspecialchars($o['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
