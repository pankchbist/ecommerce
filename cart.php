<?php
$page_title = 'Cart';
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // product_id => qty
}

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'add' && $id > 0) {
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    flash_set('success', 'Added to cart.');
    header('Location: /ecommerce/cart.php');
    exit;
}

if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    flash_set('info', 'Removed from cart.');
    header('Location: /ecommerce/cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (($_POST['qty'] ?? []) as $pid => $qty) {
        $pid = (int)$pid;
        $qty = max(0, (int)$qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$pid]);
        } else {
            $_SESSION['cart'][$pid] = $qty;
        }
    }
    flash_set('success', 'Cart updated.');
    header('Location: /ecommerce/cart.php');
    exit;
}

$productIds = array_keys($_SESSION['cart']);
$items = [];
$subtotal = 0.0;

if (count($productIds) > 0) {
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $types = str_repeat('i', count($productIds));

    $sql = "SELECT id, name, price, image, stock FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$productIds);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $pid = (int)$row['id'];
        $qty = (int)($_SESSION['cart'][$pid] ?? 0);
        $line = $qty * (float)$row['price'];
        $subtotal += $line;
        $items[] = [
            'id' => $pid,
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => $row['image'],
            'stock' => (int)$row['stock'],
            'qty' => $qty,
            'line_total' => $line,
        ];
    }
}

$page_title = 'Cart';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
      <h2 class="fw-bold mb-1">Your Cart</h2>
      <div class="text-muted">Review items before checkout.</div>
    </div>
    <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/shop.php">Continue shopping</a>
  </div>

  <div class="row g-3 mt-3">
    <div class="col-lg-8">
      <form method="post" class="card shadow-soft p-4">
        <?php if (count($items) === 0): ?>
          <div class="text-muted">Your cart is empty.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Product</th>
                  <th class="text-center" style="width: 140px;">Qty</th>
                  <th class="text-end">Price</th>
                  <th class="text-end">Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      <img src="/<?php echo htmlspecialchars($it['image'] ?: 'ecommerce/assets/images/products/placeholder.svg'); ?>" style="width: 56px; height: 56px; object-fit: cover;" class="rounded" alt="" />
                      <div>
                        <div class="fw-semibold"><?php echo htmlspecialchars($it['name']); ?></div>
                        <div class="small text-muted">In stock: <?php echo (int)$it['stock']; ?></div>
                      </div>
                    </div>
                  </td>
                  <td class="text-center">
                    <input type="number" min="0" class="form-control" name="qty[<?php echo (int)$it['id']; ?>]" value="<?php echo (int)$it['qty']; ?>" />
                  </td>
                  <td class="text-end">$<?php echo number_format($it['price'], 2); ?></td>
                  <td class="text-end">$<?php echo number_format($it['line_total'], 2); ?></td>
                  <td class="text-end">
                    <a class="btn btn-link text-danger" href="/ecommerce/cart.php?action=remove&id=<?php echo (int)$it['id']; ?>">Remove</a>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="d-flex justify-content-end">
            <button class="btn btn-primary btn-rounded" type="submit">Update cart</button>
          </div>
        <?php endif; ?>
      </form>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-soft p-4">
        <h5 class="fw-bold">Summary</h5>
        <div class="d-flex justify-content-between mt-3">
          <div class="text-muted">Subtotal</div>
          <div class="fw-semibold">$<?php echo number_format($subtotal, 2); ?></div>
        </div>
        <div class="d-flex justify-content-between mt-2">
          <div class="text-muted">Shipping</div>
          <div class="fw-semibold">$0.00</div>
        </div>
        <hr />
        <div class="d-flex justify-content-between">
          <div class="fw-bold">Total</div>
          <div class="fw-bold">$<?php echo number_format($subtotal, 2); ?></div>
        </div>
        <div class="mt-4">
          <a class="btn btn-success btn-rounded w-100 <?php echo $subtotal<=0?'disabled':''; ?>" href="/ecommerce/checkout.php">Proceed to checkout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
