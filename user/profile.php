<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        flash_set('danger', 'Name is required.');
        header('Location: /ecommerce/user/profile.php');
        exit;
    }

    $stmt = $conn->prepare('UPDATE users SET name = ? WHERE id = ?');
    $stmt->bind_param('si', $name, $user['id']);
    $stmt->execute();

    $_SESSION['user']['name'] = $name;
    flash_set('success', 'Profile updated.');
    header('Location: /ecommerce/user/profile.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card shadow-soft p-4">
        <div class="fw-bold mb-1">Hello, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></div>
        <div class="text-muted small"><?php echo htmlspecialchars($_SESSION['user']['email']); ?></div>
        <hr />
        <div class="d-grid gap-2">
          <a class="btn btn-primary btn-rounded" href="/ecommerce/user/orders.php">Order history</a>
          <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/shop.php">Continue shopping</a>
          <a class="btn btn-link text-danger" href="/ecommerce/user/logout.php">Logout</a>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card shadow-soft p-4">
        <h3 class="fw-bold">Profile</h3>
        <form id="profileForm" method="post" class="mt-3" novalidate>
          <div class="form-outline mb-3">
            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user']['name']); ?>" required />
            <label class="form-label" for="name">Full name</label>
          </div>

          <div class="form-outline mb-3">
            <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>" disabled />
            <label class="form-label" for="email">Email</label>
          </div>

          <button class="btn btn-primary btn-rounded" type="submit">Save changes</button>
        </form>
      </div>

      <div class="card shadow-soft p-4 mt-3">
        <h5 class="fw-bold">Quick links</h5>
        <div class="d-flex flex-wrap gap-2 mt-2">
          <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/cart.php">Cart</a>
          <a class="btn btn-outline-primary btn-rounded" href="/ecommerce/checkout.php">Checkout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(function(){
  $('#profileForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
