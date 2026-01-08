-- Create DB: ecommerce_db (create it in phpMyAdmin first)

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  description TEXT NOT NULL,
  category INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  popularity INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','shipped','delivered') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT IGNORE INTO categories (id, name) VALUES
  (1, 'Electronics'),
  (2, 'Fashion'),
  (3, 'Home & Kitchen'),
  (4, 'Beauty');

INSERT IGNORE INTO products (id, name, description, category, price, stock, image, popularity) VALUES
  (1, 'Wireless Headphones', 'Premium sound with active noise cancellation and long battery life.', 1, 79.99, 50, 'assets/images/products/headphones.jpg', 90),
  (2, 'Smart Watch', 'Track your fitness, notifications, and sleep with a sleek modern design.', 1, 129.00, 30, 'assets/images/products/smartwatch.jpg', 75),
  (3, 'Minimal Sneakers', 'Comfortable everyday sneakers with breathable materials.', 2, 59.99, 40, 'assets/images/products/sneakers.jpg', 60),
  (4, 'Skincare Kit', 'Complete skincare routine bundle for glowing healthy skin.', 4, 39.50, 25, 'assets/images/products/skincare.jpg', 55);
