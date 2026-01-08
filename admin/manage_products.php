<?php
$page_title = 'Manage Products';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/admin_header.php';

$res = $conn->query('SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category ORDER BY p.id DESC');
$products = [];
while ($row = $res->fetch_assoc()) {
    $products[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Products</h2>
    <div class="text-muted">Add, edit, delete products.</div>
  </div>
  <a class="btn btn-primary btn-rounded" href="/ecommerce/admin/add_product.php">Add product</a>
</div>

<div class="card shadow-soft p-4">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Category</th>
          <th class="text-end">Price</th>
          <th class="text-end">Stock</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?php echo (int)$p['id']; ?></td>
          <td>
            <div class="d-flex align-items-center gap-3">
              <img src="/<?php echo htmlspecialchars($p['image'] ?: 'ecommerce/assets/images/products/placeholder.svg'); ?>" style="width: 46px; height: 46px; object-fit: cover;" class="rounded" alt="" />
              <div class="fw-semibold"><?php echo htmlspecialchars($p['name']); ?></div>
            </div>
          </td>
          <td class="text-muted"><?php echo htmlspecialchars($p['category_name']); ?></td>
          <td class="text-end">$<?php echo number_format((float)$p['price'], 2); ?></td>
          <td class="text-end"><?php echo (int)$p['stock']; ?></td>
          <td class="text-end">
            <a class="btn btn-outline-primary btn-rounded btn-sm" href="/ecommerce/admin/edit_product.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
            <form method="post" action="/ecommerce/admin_actions.php" class="d-inline" onsubmit="return confirm('Delete this product?');">
              <input type="hidden" name="action" value="product_delete" />
              <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>" />
              <button class="btn btn-link text-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
