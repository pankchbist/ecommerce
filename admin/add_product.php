<?php
$page_title = 'Add Product';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$cats = [];
$res = $conn->query('SELECT id, name FROM categories ORDER BY name ASC');
while ($row = $res->fetch_assoc()) {
    $cats[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Add product</h2>
    <div class="text-muted">Create a new product listing.</div>
  </div>
  <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/admin/manage_products.php">Back</a>
</div>

<div class="card shadow-soft p-4" style="max-width: 900px;">
  <form method="post" action="/ecommerce/admin_actions.php" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="action" value="product_add" />

    <div class="row g-3">
      <div class="col-md-6">
        <div class="form-outline">
          <input type="text" id="name" name="name" class="form-control" required />
          <label class="form-label" for="name">Product name</label>
        </div>
      </div>

      <div class="col-md-6">
        <select class="form-select" name="category" required>
          <option value="" selected disabled>Choose category</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12">
        <div class="form-outline">
          <textarea id="desc" name="description" class="form-control" rows="4" required></textarea>
          <label class="form-label" for="desc">Description</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-outline">
          <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required />
          <label class="form-label" for="price">Price</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-outline">
          <input type="number" min="0" id="stock" name="stock" class="form-control" required />
          <label class="form-label" for="stock">Stock</label>
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" />
      </div>

      <div class="col-12">
        <button class="btn btn-primary btn-rounded" type="submit">Save product</button>
      </div>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
