<?php
$page_title = 'Admin Dashboard';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/includes/admin_header.php';

$totUsers = (int)$conn->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'];
$totProducts = (int)$conn->query('SELECT COUNT(*) c FROM products')->fetch_assoc()['c'];
$totOrders = (int)$conn->query('SELECT COUNT(*) c FROM orders')->fetch_assoc()['c'];
$totSales = (float)$conn->query('SELECT COALESCE(SUM(total_amount),0) s FROM orders')->fetch_assoc()['s'];

$salesRows = [];
$res = $conn->query("SELECT DATE(created_at) d, COALESCE(SUM(total_amount),0) s FROM orders GROUP BY DATE(created_at) ORDER BY d ASC LIMIT 30");
while ($row = $res->fetch_assoc()) {
    $salesRows[] = $row;
}

$labels = array_map(fn($r) => $r['d'], $salesRows);
$values = array_map(fn($r) => (float)$r['s'], $salesRows);
?>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-1">Dashboard</h2>
    <div class="text-muted">Overview of your store.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6 col-xl-3">
    <div class="card shadow-soft p-4">
      <div class="text-muted small">Total users</div>
      <div class="fs-3 fw-bold"><?php echo $totUsers; ?></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card shadow-soft p-4">
      <div class="text-muted small">Total products</div>
      <div class="fs-3 fw-bold"><?php echo $totProducts; ?></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card shadow-soft p-4">
      <div class="text-muted small">Total orders</div>
      <div class="fs-3 fw-bold"><?php echo $totOrders; ?></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card shadow-soft p-4">
      <div class="text-muted small">Total sales</div>
      <div class="fs-3 fw-bold">$<?php echo number_format($totSales, 2); ?></div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-12">
    <div class="card shadow-soft p-4">
      <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
          <h5 class="fw-bold mb-1">Sales chart</h5>
          <div class="text-muted small">Last 30 days (based on orders).</div>
        </div>
      </div>
      <canvas id="salesChart" height="90"></canvas>
    </div>
  </div>
</div>

<script>
const salesLabels = <?php echo json_encode($labels); ?>;
const salesValues = <?php echo json_encode($values); ?>;
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: salesLabels,
    datasets: [{
      label: 'Sales',
      data: salesValues,
      borderColor: '#0d6efd',
      backgroundColor: 'rgba(13,110,253,0.12)',
      fill: true,
      tension: 0.35,
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true }
    }
  }
});
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
