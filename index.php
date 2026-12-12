<?php
require '../config/db.php';require '../includes/auth.php';requireAdmin();
$users=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$products=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$orders=(int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$active=(int)$pdo->query('SELECT COUNT(*) FROM users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 30 DAY)')->fetchColumn();
$revenue=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled'")->fetchColumn();
$daily=$pdo->query("SELECT DATE(created_at) day, COUNT(*) total FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY day")->fetchAll();
$labels=array_column($daily,'day');$values=array_map('intval',array_column($daily,'total'));
$pageTitle='Admin Dashboard';include '../includes/header.php';?>
<h2>Admin Dashboard</h2><div class="row g-3 my-3">
<?php foreach(['Users'=>$users,'Products'=>$products,'Orders'=>$orders,'Active Users (30d)'=>$active,'Revenue'=>'₹'.number_format($revenue,2)] as $label=>$value): ?>
<div class="col-md-4 col-lg"><div class="card p-3 h-100"><div class="text-muted"><?= e($label) ?></div><div class="stat"><?= e($value) ?></div></div></div><?php endforeach; ?></div>
<div class="card p-3 mb-4"><h5>Orders per day (last 7 days)</h5><canvas id="ordersChart" height="100"></canvas></div>
<div class="d-flex gap-2 flex-wrap"><a class="btn btn-primary" href="products.php">Manage Products</a><a class="btn btn-outline-primary" href="orders.php">Manage Orders</a><a class="btn btn-outline-primary" href="tasks.php">Manage Tasks</a><a class="btn btn-outline-secondary" href="users.php">View Users</a></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script>
new Chart(document.getElementById('ordersChart'),{type:'bar',data:{labels:<?= json_encode($labels) ?>,datasets:[{label:'Orders',data:<?= json_encode($values) ?>}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>
<?php include '../includes/footer.php'; ?>
