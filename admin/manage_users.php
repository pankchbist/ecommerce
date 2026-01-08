<?php
$page_title = 'Manage Users';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$res = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");
$users = [];
while ($row = $res->fetch_assoc()) {
    $users[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Users</h2>
    <div class="text-muted">View or delete users.</div>
  </div>
</div>

<div class="card shadow-soft p-4">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?php echo (int)$u['id']; ?></td>
          <td class="fw-semibold"><?php echo htmlspecialchars($u['name']); ?></td>
          <td class="text-muted"><?php echo htmlspecialchars($u['email']); ?></td>
          <td><span class="badge badge-soft"><?php echo htmlspecialchars($u['role']); ?></span></td>
          <td class="text-end">
            <?php if ((int)$u['id'] === (int)$_SESSION['user']['id']): ?>
              <span class="text-muted small">Current admin</span>
            <?php else: ?>
              <form method="post" action="/ecommerce/admin_actions.php" class="d-inline" onsubmit="return confirm('Delete this user?');">
                <input type="hidden" name="action" value="user_delete" />
                <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>" />
                <button class="btn btn-link text-danger" type="submit">Delete</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
