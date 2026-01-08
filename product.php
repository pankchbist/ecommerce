<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(404);
    echo '<div class="container mt-4"><div class="card shadow-soft p-4">Product not found.</div></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $conn->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    http_response_code(404);
    echo '<div class="container mt-4"><div class="card shadow-soft p-4">Product not found.</div></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$related = [];
$stmt2 = $conn->prepare('SELECT id, name, price, image FROM products WHERE category = ? AND id <> ? ORDER BY popularity DESC LIMIT 8');
$stmt2->bind_param('ii', $p['category'], $id);
$stmt2->execute();
$res2 = $stmt2->get_result();
while ($row = $res2->fetch_assoc()) {
    $related[] = $row;
}

$page_title = $p['name'];
?>

<div class="container mt-4">
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-soft p-3">
        <div id="productCarousel" class="carousel slide" data-mdb-ride="carousel">
          <div class="carousel-inner rounded">
            <div class="carousel-item active">
              <img src="/<?php echo htmlspecialchars($p['image'] ?: 'ecommerce/assets/images/products/placeholder.svg'); ?>" class="d-block w-100" style="height: 420px; object-fit: cover;" alt="" />
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-soft p-4">
        <div class="text-muted small"><?php echo htmlspecialchars($p['category_name']); ?></div>
        <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($p['name']); ?></h2>
        <div class="h4 fw-bold text-primary mb-3">$<?php echo number_format((float)$p['price'], 2); ?></div>
        <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>

        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary btn-rounded" href="/ecommerce/cart.php?action=add&id=<?php echo (int)$p['id']; ?>">Add to cart</a>
          <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/shop.php?category=<?php echo (int)$p['category']; ?>">Browse similar</a>
        </div>

        <div class="mt-4 small text-muted">Stock: <?php echo (int)$p['stock']; ?></div>
      </div>

      <div class="card shadow-soft p-4 mt-3">
        <h5 class="fw-bold">Reviews</h5>
        <div class="text-muted">(Mock reviews placeholder)</div>
      </div>
    </div>
  </div>

  <div class="mt-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <h3 class="fw-bold mb-0">Related products</h3>
      <a href="/ecommerce/shop.php?category=<?php echo (int)$p['category']; ?>" class="text-primary">View category</a>
    </div>

    <div class="row g-3">
      <?php if (count($related) === 0): ?>
        <div class="col-12"><div class="card shadow-soft p-4">No related products.</div></div>
      <?php endif; ?>

      <?php foreach ($related as $rp): ?>
        <div class="col-6 col-lg-3">
          <div class="card product-card shadow-soft h-100">
            <a href="/ecommerce/product.php?id=<?php echo (int)$rp['id']; ?>">
              <img class="card-img-top" style="height: 170px; object-fit: cover;" src="/<?php echo htmlspecialchars($rp['image'] ?: 'ecommerce/assets/images/products/placeholder.svg'); ?>" alt="" />
            </a>
            <div class="card-body">
              <a class="fw-semibold text-dark" href="/ecommerce/product.php?id=<?php echo (int)$rp['id']; ?>"><?php echo htmlspecialchars($rp['name']); ?></a>
              <div class="mt-2 fw-bold">$<?php echo number_format((float)$rp['price'], 2); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
