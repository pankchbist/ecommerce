<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_admin();

$action = (string)($_POST['action'] ?? '');

function redirect_back(string $fallback): void
{
    $to = $_SERVER['HTTP_REFERER'] ?? $fallback;
    header('Location: ' . $to);
    exit;
}

function sanitize_filename(string $name): string
{
    $name = preg_replace('/[^a-zA-Z0-9._-]+/', '_', $name);
    return trim($name, '_');
}

if ($action === 'category_add') {
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        flash_set('danger', 'Category name is required.');
        redirect_back('/ecommerce/admin/manage_categories.php');
    }

    try {
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->bind_param('s', $name);
        $stmt->execute();
        flash_set('success', 'Category added.');
    } catch (Throwable $e) {
        flash_set('danger', 'Category already exists.');
    }
    redirect_back('/ecommerce/admin/manage_categories.php');
}

if ($action === 'category_update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    if ($id <= 0 || $name === '') {
        flash_set('danger', 'Invalid request.');
        redirect_back('/ecommerce/admin/manage_categories.php');
    }

    try {
        $stmt = $conn->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $stmt->bind_param('si', $name, $id);
        $stmt->execute();
        flash_set('success', 'Category updated.');
    } catch (Throwable $e) {
        flash_set('danger', 'Could not update category.');
    }
    redirect_back('/ecommerce/admin/manage_categories.php');
}

if ($action === 'category_delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash_set('danger', 'Invalid category.');
        redirect_back('/ecommerce/admin/manage_categories.php');
    }

    try {
        $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash_set('success', 'Category deleted.');
    } catch (Throwable $e) {
        flash_set('danger', 'Cannot delete category (may be used by products).');
    }
    redirect_back('/ecommerce/admin/manage_categories.php');
}

if ($action === 'product_add' || $action === 'product_update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $category = (int)($_POST['category'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($name === '' || $description === '' || $category <= 0 || $price < 0 || $stock < 0) {
        flash_set('danger', 'Please fill all required fields.');
        redirect_back('/ecommerce/admin/manage_products.php');
    }

    $imagePath = null;
    if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $uploadDirFs = __DIR__ . '/assets/images/products/uploads';
        if (!is_dir($uploadDirFs)) {
            mkdir($uploadDirFs, 0777, true);
        }

        $orig = sanitize_filename($_FILES['image']['name'] ?? 'upload');
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
            flash_set('danger', 'Invalid image type.');
            redirect_back('/ecommerce/admin/manage_products.php');
        }

        $final = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destFs = $uploadDirFs . '/' . $final;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destFs)) {
            flash_set('danger', 'Failed to upload image.');
            redirect_back('/ecommerce/admin/manage_products.php');
        }

        $imagePath = 'assets/images/products/uploads/' . $final;
    }

    if ($action === 'product_add') {
        $stmt = $conn->prepare('INSERT INTO products (name, description, category, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)');
        $img = $imagePath;
        $stmt->bind_param('ssidis', $name, $description, $category, $price, $stock, $img);
        $stmt->execute();
        flash_set('success', 'Product added.');
        header('Location: /ecommerce/admin/manage_products.php');
        exit;
    }

    if ($id <= 0) {
        flash_set('danger', 'Invalid product.');
        redirect_back('/ecommerce/admin/manage_products.php');
    }

    if ($imagePath !== null) {
        $stmt = $conn->prepare('UPDATE products SET name=?, description=?, category=?, price=?, stock=?, image=? WHERE id=?');
        $stmt->bind_param('ssidisi', $name, $description, $category, $price, $stock, $imagePath, $id);
    } else {
        $stmt = $conn->prepare('UPDATE products SET name=?, description=?, category=?, price=?, stock=? WHERE id=?');
        $stmt->bind_param('ssiddi', $name, $description, $category, $price, $stock, $id);
    }
    $stmt->execute();
    flash_set('success', 'Product updated.');
    header('Location: /ecommerce/admin/manage_products.php');
    exit;
}

if ($action === 'product_delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash_set('danger', 'Invalid product.');
        redirect_back('/ecommerce/admin/manage_products.php');
    }

    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash_set('success', 'Product deleted.');
    redirect_back('/ecommerce/admin/manage_products.php');
}

if ($action === 'order_update_status') {
    $id = (int)($_POST['id'] ?? 0);
    $status = (string)($_POST['status'] ?? 'pending');
    if ($id <= 0 || !in_array($status, ['pending','shipped','delivered'], true)) {
        flash_set('danger', 'Invalid request.');
        redirect_back('/ecommerce/admin/manage_orders.php');
    }

    $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    flash_set('success', 'Order status updated.');
    redirect_back('/ecommerce/admin/manage_orders.php');
}

if ($action === 'user_delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash_set('danger', 'Invalid user.');
        redirect_back('/ecommerce/admin/manage_users.php');
    }

    if ((int)$_SESSION['user']['id'] === $id) {
        flash_set('danger', 'You cannot delete the current admin.');
        redirect_back('/ecommerce/admin/manage_users.php');
    }

    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash_set('success', 'User deleted.');
    redirect_back('/ecommerce/admin/manage_users.php');
}

flash_set('danger', 'Unknown action.');
redirect_back('/ecommerce/admin/index.php');
