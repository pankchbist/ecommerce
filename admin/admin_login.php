<?php
$page_title = 'Admin Login';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (is_admin()) {
    header('Location: /ecommerce/admin/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        flash_set('danger', 'Email and password are required.');
        header('Location: /ecommerce/admin/admin_login.php');
        exit;
    }

    $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password']) || $user['role'] !== 'admin') {
        flash_set('danger', 'Invalid admin credentials.');
        header('Location: /ecommerce/admin/admin_login.php');
        exit;
    }

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    flash_set('success', 'Welcome, admin.');
    header('Location: /ecommerce/admin/index.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4" style="max-width: 520px;">
  <div class="card shadow-soft p-4">
    <h3 class="fw-bold mb-1">Admin Login</h3>
    <div class="text-muted">Access the admin panel.</div>

    <form id="adminLoginForm" method="post" class="mt-4" novalidate>
      <div class="form-outline mb-3">
        <input type="email" id="email" name="email" class="form-control" required />
        <label class="form-label" for="email">Email</label>
      </div>

      <div class="form-outline mb-3">
        <input type="password" id="password" name="password" class="form-control" required />
        <label class="form-label" for="password">Password</label>
      </div>

      <button type="submit" class="btn btn-primary btn-rounded w-100">Login</button>
      <div class="text-center mt-3">
        <a href="/ecommerce/index.php">Back to site</a>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  $('#adminLoginForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
