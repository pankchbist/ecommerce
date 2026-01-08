<?php
$page_title = 'Sign up';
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
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        flash_set('danger', 'All fields are required.');
        header('Location: /ecommerce/user/signup.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('danger', 'Please enter a valid email.');
        header('Location: /ecommerce/user/signup.php');
        exit;
    }

    if (strlen($password) < 6) {
        flash_set('danger', 'Password must be at least 6 characters.');
        header('Location: /ecommerce/user/signup.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "user")');
        $stmt->bind_param('sss', $name, $email, $hash);
        $stmt->execute();

        $_SESSION['user'] = [
            'id' => $conn->insert_id,
            'name' => $name,
            'email' => $email,
            'role' => 'user',
        ];

        flash_set('success', 'Account created successfully.');
        header('Location: /ecommerce/user/profile.php');
        exit;
    } catch (Throwable $e) {
        $code = (int)($e->getCode() ?? 0);
        if ($code === 1062) {
            flash_set('danger', 'This email is already registered.');
        } else {
            flash_set('danger', 'Signup failed. Please re-import schema.sql and try again.');
        }
        header('Location: /ecommerce/user/signup.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4" style="max-width: 520px;">
  <div class="card shadow-soft p-4">
    <h3 class="fw-bold mb-1">Create account</h3>
    <div class="text-muted">Join to track orders and checkout faster.</div>

    <form id="signupForm" method="post" class="mt-4" novalidate>
      <div class="form-outline mb-3">
        <input type="text" id="name" name="name" class="form-control" required />
        <label class="form-label" for="name">Full name</label>
      </div>

      <div class="form-outline mb-3">
        <input type="email" id="email" name="email" class="form-control" required />
        <label class="form-label" for="email">Email</label>
      </div>

      <div class="form-outline mb-3">
        <input type="password" id="password" name="password" class="form-control" minlength="6" required />
        <label class="form-label" for="password">Password</label>
      </div>

      <button type="submit" class="btn btn-primary btn-rounded w-100">Sign up</button>

      <div class="text-center mt-3">
        <a href="/ecommerce/user/login.php">Already have an account? Login</a>
      </div>
    </form>
  </div>
</div>

<script>
$(function(){
  $('#signupForm').on('submit', function(){
    return this.checkValidity();
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
