<?php
$page_title = 'Forgot Password';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('danger', 'Please enter a valid email.');
        header('Location: /ecommerce/user/forgot_password.php');
        exit;
    }

    // Mock reset: we do not email a link in this demo.
    // If email exists, show success anyway to avoid account enumeration.
    flash_set('success', 'If your email exists, a reset link has been sent (mock).');
    header('Location: /ecommerce/user/login.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4" style="max-width: 520px;">
  <div class="card shadow-soft p-4">
    <h3 class="fw-bold mb-1">Reset password</h3>
    <div class="text-muted">Enter your email to receive reset instructions (mock).</div>

    <form id="forgotForm" method="post" class="mt-4" novalidate>
      <div class="form-outline mb-3">
        <input type="email" id="email" name="email" class="form-control" required />
        <label class="form-label" for="email">Email</label>
      </div>

      <button type="submit" class="btn btn-primary btn-rounded w-100">Send reset link</button>

      <div class="text-center mt-3">
        <a href="/ecommerce/user/login.php">Back to login</a>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  $('#forgotForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
