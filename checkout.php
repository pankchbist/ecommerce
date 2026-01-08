<?php
$page_title = 'Checkout';
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

$cart = $_SESSION['cart'] ?? [];
if (count($cart) === 0) {
    flash_set('warning', 'Your cart is empty.');
    header('Location: /ecommerce/shop.php');
    exit;
}

$productIds = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($productIds), '?'));
$types = str_repeat('i', count($productIds));
$sql = "SELECT id, name, price, stock FROM products WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$productIds);
$stmt->execute();
$res = $stmt->get_result();

$products = [];
while ($row = $res->fetch_assoc()) {
    $products[(int)$row['id']] = $row;
}

$subtotal = 0.0;
foreach ($cart as $pid => $qty) {
    $pid = (int)$pid;
    $qty = (int)$qty;
    if (!isset($products[$pid])) continue;
    $subtotal += $qty * (float)$products[$pid]['price'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $city = trim((string)($_POST['city'] ?? ''));
    $country = trim((string)($_POST['country'] ?? ''));

    if ($name === '' || $address === '' || $city === '' || $country === '') {
        flash_set('danger', 'Please fill all required fields.');
        header('Location: /ecommerce/checkout.php');
        exit;
    }

    $conn->begin_transaction();
    try {
        $uid = (int)($_SESSION['user']['id']);

        $stmtO = $conn->prepare('INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, \"pending\")');
        $stmtO->bind_param('id', $uid, $subtotal);
        $stmtO->execute();
        $orderId = $conn->insert_id;

        $stmtItem = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stmtStock = $conn->prepare('UPDATE products SET stock = stock - ?, popularity = popularity + ? WHERE id = ? AND stock >= ?');

        foreach ($cart as $pid => $qty) {
            $pid = (int)$pid;
            $qty = (int)$qty;
            if (!isset($products[$pid])) continue;

            $price = (float)$products[$pid]['price'];
            $stmtItem->bind_param('iiid', $orderId, $pid, $qty, $price);
            $stmtItem->execute();

            $stmtStock->bind_param('iiii', $qty, $qty, $pid, $qty);
            $stmtStock->execute();
            if ($stmtStock->affected_rows === 0) {
                throw new Exception('Insufficient stock for one or more items.');
            }
        }

        $conn->commit();
        $_SESSION['cart'] = [];
        flash_set('success', 'Order placed successfully (mock payment confirmed).');
        header('Location: /ecommerce/user/orders.php');
        exit;
    } catch (Throwable $e) {
        $conn->rollback();
        flash_set('danger', 'Checkout failed.');
        header('Location: /ecommerce/checkout.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card shadow-soft p-4">
        <h3 class="fw-bold">Billing & Shipping</h3>
        <form id="checkoutForm" method="post" class="mt-3">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" id="name" name="name" class="form-control" required />
                <label class="form-label" for="name">Full name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" id="country" name="country" class="form-control" required />
                <label class="form-label" for="country">Country</label>
              </div>
            </div>
            <div class="col-12">
              <div class="form-outline">
                <input type="text" id="address" name="address" class="form-control" required />
                <label class="form-label" for="address">Address</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-outline">
                <input type="text" id="city" name="city" class="form-control" required />
                <label class="form-label" for="city">City</label>
              </div>
            </div>
          </div>

          <hr class="my-4" />

          <h5 class="fw-bold">Payment</h5>
          <div class="text-muted small">Mock payment confirmation (no gateway integration).</div>

          <button class="btn btn-success btn-rounded mt-4" type="submit">Confirm & Place Order</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-soft p-4">
        <h5 class="fw-bold">Order Summary</h5>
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
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
  $('#checkoutForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
