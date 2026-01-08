<?php
$page_title = 'Edit Product';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    flash_set('danger', 'Invalid product.');
    header('Location: /ecommerce/admin/manage_products.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) {
    flash_set('danger', 'Product not found.');
    header('Location: /ecommerce/admin/manage_products.php');
    exit;
}

$cats = [];
$res = $conn->query('SELECT id, name FROM categories ORDER BY name ASC');
while ($row = $res->fetch_assoc()) {
    $cats[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Edit product</h2>
    <div class="text-muted">Update product details and image.</div>
  </div>
  <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/admin/manage_products.php">Back</a>
</div>

<div class="card shadow-soft p-4" style="max-width: 900px;">
  <form method="post" action="/ecommerce/admin_actions.php" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="action" value="product_update" />
    <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>" />

    <div class="row g-3">
      <div class="col-md-6">
        <div class="form-outline">
          <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required />
          <label class="form-label" for="name">Product name</label>
        </div>
      </div>

      <div class="col-md-6">
        <select class="form-select" name="category" required>
          <?php foreach ($cats as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" <?php echo ((int)$product['category']===(int)$c['id'])?'selected':''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12">
        <div class="form-outline">
          <textarea id="desc" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
          <label class="form-label" for="desc">Description</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-outline">
          <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" required />
          <label class="form-label" for="price">Price</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-outline">
          <input type="number" min="0" id="stock" name="stock" class="form-control" value="<?php echo (int)$product['stock']; ?>" required />
          <label class="form-label" for="stock">Stock</label>
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label">Replace image</label>
        <input type="file" name="image" class="form-control" accept="image/*" />
        <div class="small text-muted mt-2">Current: <?php echo htmlspecialchars($product['image'] ?: 'none'); ?></div>
      </div>

      <div class="col-12">
        <button class="btn btn-primary btn-rounded" type="submit">Save changes</button>
      </div>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
