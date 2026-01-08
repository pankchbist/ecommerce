<?php
$page_title = 'Login';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (is_logged_in()) {
    header('Location: /ecommerce/user/profile.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        flash_set('danger', 'Email and password are required.');
        header('Location: /ecommerce/user/login.php');
        exit;
    }

    $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password'])) {
        flash_set('danger', 'Invalid credentials.');
        header('Location: /ecommerce/user/login.php');
        exit;
    }

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    flash_set('success', 'Welcome back!');

    if ($user['role'] === 'admin') {
        header('Location: /ecommerce/admin/index.php');
    } else {
        header('Location: /ecommerce/user/profile.php');
    }
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4" style="max-width: 520px;">
  <div class="card shadow-soft p-4">
    <h3 class="fw-bold mb-1">Welcome back</h3>
    <div class="text-muted">Login to continue shopping.</div>

    <form id="loginForm" method="post" class="mt-4" novalidate>
      <div class="form-outline mb-3">
        <input type="email" id="email" name="email" class="form-control" required />
        <label class="form-label" for="email">Email</label>
      </div>

      <div class="form-outline mb-3">
        <input type="password" id="password" name="password" class="form-control" required />
        <label class="form-label" for="password">Password</label>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/ecommerce/user/forgot_password.php">Forgot password?</a>
        <a href="/ecommerce/user/signup.php">Create account</a>
      </div>

      <button type="submit" class="btn btn-primary btn-rounded w-100">Login</button>
    </form>
  </div>
</div>

<script>
$(function(){
  $('#loginForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
