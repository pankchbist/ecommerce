<?php
$page_title = 'Shop';
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/header.php';

$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$sort = isset($_GET['sort']) ? (string)$_GET['sort'] : 'popularity';

$categories = [];
$resCat = $conn->query('SELECT id, name FROM categories ORDER BY name ASC');
while ($row = $resCat->fetch_assoc()) {
    $categories[] = $row;
}

$orderBy = 'p.popularity DESC, p.created_at DESC';
if ($sort === 'price_asc') $orderBy = 'p.price ASC';
if ($sort === 'price_desc') $orderBy = 'p.price DESC';

$params = [];
$types = '';
$where = ' WHERE 1=1 ';
if ($category > 0) {
    $where .= ' AND p.category = ? ';
    $types .= 'i';
    $params[] = $category;
}
if ($q !== '') {
    $where .= ' AND (p.name LIKE ? OR p.description LIKE ?) ';
    $types .= 'ss';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}

$sql = "SELECT p.id, p.name, p.price, p.image, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category $where ORDER BY $orderBy";
$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
      <h2 class="fw-bold mb-1">Shop</h2>
      <div class="text-muted">Find products you’ll love.</div>
    </div>
    <form class="d-flex gap-2" method="get" action="/ecommerce/shop.php">
      <input type="hidden" name="category" value="<?php echo (int)$category; ?>" />
      <div class="form-outline" style="min-width: 240px;">
        <input type="text" id="search" name="q" class="form-control" value="<?php echo htmlspecialchars($q); ?>" />
        <label class="form-label" for="search">Search products</label>
      </div>
      <button class="btn btn-primary btn-rounded" type="submit">Search</button>
    </form>
  </div>

  <div class="row g-3 mt-3">
    <div class="col-lg-3">
      <div class="card shadow-soft p-4">
        <h5 class="fw-bold">Filters</h5>
        <div class="mt-3">
          <div class="fw-semibold mb-2">Category</div>
          <div class="list-group list-group-light">
            <a class="list-group-item list-group-item-action <?php echo $category===0?'active':''; ?>" href="/ecommerce/shop.php?sort=<?php echo urlencode($sort); ?>&q=<?php echo urlencode($q); ?>">All</a>
            <?php foreach ($categories as $cat): ?>
              <a class="list-group-item list-group-item-action <?php echo $category===(int)$cat['id']?'active':''; ?>" href="/ecommerce/shop.php?category=<?php echo (int)$cat['id']; ?>&sort=<?php echo urlencode($sort); ?>&q=<?php echo urlencode($q); ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="mt-4">
          <div class="fw-semibold mb-2">Sort by</div>
          <select class="form-select" onchange="location = this.value;">
            <?php
              $base = '/ecommerce/shop.php?category='.(int)$category.'&q='.urlencode($q).'&sort=';
              $opts = [
                'popularity' => 'Popularity',
                'price_asc' => 'Price: Low to High',
                'price_desc' => 'Price: High to Low',
              ];
            ?>
            <?php foreach ($opts as $k => $label): ?>
              <option value="<?php echo $base . urlencode($k); ?>" <?php echo $sort===$k?'selected':''; ?>><?php echo htmlspecialchars($label); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="col-lg-9">
      <div class="row g-3">
        <?php if (count($products) === 0): ?>
          <div class="col-12">
            <div class="card shadow-soft p-4">No products found.</div>
          </div>
        <?php endif; ?>

        <?php foreach ($products as $p): ?>
          <div class="col-6 col-lg-4">
            <div class="card product-card shadow-soft h-100">
              <a href="/ecommerce/product.php?id=<?php echo (int)$p['id']; ?>">
                <img class="card-img-top" style="height: 190px; object-fit: cover;" src="/<?php echo htmlspecialchars($p['image'] ?: 'ecommerce/assets/images/products/placeholder.svg'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" />
              </a>
              <div class="card-body">
                <div class="small text-muted"><?php echo htmlspecialchars($p['category_name']); ?></div>
                <a class="fw-semibold text-dark" href="/ecommerce/product.php?id=<?php echo (int)$p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a>
                <div class="mt-2 fw-bold">$<?php echo number_format((float)$p['price'], 2); ?></div>
              </div>
              <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
                <a class="btn btn-primary btn-rounded w-100" href="/ecommerce/cart.php?action=add&id=<?php echo (int)$p['id']; ?>">Add to cart</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
