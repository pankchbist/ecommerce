<?php
$page_title = 'Manage Categories';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$res = $conn->query('SELECT id, name FROM categories ORDER BY name ASC');
$categories = [];
while ($row = $res->fetch_assoc()) {
    $categories[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Categories</h2>
    <div class="text-muted">Add, edit, or delete categories.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card shadow-soft p-4">
      <h5 class="fw-bold">Add category</h5>
      <form method="post" action="/ecommerce/admin_actions.php" class="mt-3" novalidate>
        <input type="hidden" name="action" value="category_add" />
        <div class="form-outline mb-3">
          <input type="text" id="catname" name="name" class="form-control" required />
          <label class="form-label" for="catname">Category name</label>
        </div>
        <button class="btn btn-primary btn-rounded" type="submit">Add</button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card shadow-soft p-4">
      <h5 class="fw-bold">All categories</h5>
      <div class="table-responsive mt-2">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($categories as $c): ?>
            <tr>
              <td><?php echo (int)$c['id']; ?></td>
              <td>
                <form class="d-flex gap-2" method="post" action="/ecommerce/admin_actions.php">
                  <input type="hidden" name="action" value="category_update" />
                  <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>" />
                  <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($c['name']); ?>" required />
                  <button class="btn btn-outline-primary btn-rounded btn-sm" type="submit">Save</button>
                </form>
              </td>
              <td class="text-end">
                <form method="post" action="/ecommerce/admin_actions.php" onsubmit="return confirm('Delete this category?');" class="d-inline">
                  <input type="hidden" name="action" value="category_delete" />
                  <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>" />
                  <button class="btn btn-link text-danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
