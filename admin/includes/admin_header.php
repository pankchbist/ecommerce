<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
$flash = flash_get();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($page_title ?? 'Admin'); ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.css" rel="stylesheet" />

  <link href="/ecommerce/assets/css/style.css" rel="stylesheet" />
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <aside class="col-lg-2 bg-white border-end min-vh-100 p-3">
      <div class="fw-bold fs-5 mb-3">Admin<span class="text-primary">Panel</span></div>
      <div class="text-muted small mb-3">Signed in as<br><span class="fw-semibold"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></span></div>

      <div class="list-group list-group-light">
        <a class="list-group-item list-group-item-action" href="/ecommerce/admin/index.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
        <a class="list-group-item list-group-item-action" href="/ecommerce/admin/manage_products.php"><i class="fa-solid fa-box me-2"></i>Products</a>
        <a class="list-group-item list-group-item-action" href="/ecommerce/admin/manage_categories.php"><i class="fa-solid fa-tags me-2"></i>Categories</a>
        <a class="list-group-item list-group-item-action" href="/ecommerce/admin/manage_orders.php"><i class="fa-solid fa-receipt me-2"></i>Orders</a>
        <a class="list-group-item list-group-item-action" href="/ecommerce/admin/manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
      </div>

      <div class="mt-4">
        <a class="btn btn-outline-danger btn-rounded w-100" href="/ecommerce/user/logout.php">Logout</a>
      </div>
    </aside>

    <main class="col-lg-10 p-4">
      <?php if ($flash): ?>
        <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> shadow-sm" role="alert">
          <?php echo htmlspecialchars($flash['message']); ?>
        </div>
      <?php endif; ?>
