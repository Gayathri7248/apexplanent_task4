<?php
require 'config/db.php';require 'includes/auth.php';requireLogin();
$stmt=$pdo->prepare('SELECT o.*, GROUP_CONCAT(CONCAT(p.name," × ",oi.quantity) SEPARATOR ", ") items FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN products p ON p.id=oi.product_id WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC');
$stmt->execute([$_SESSION['user_id']]);$orders=$stmt->fetchAll();$pageTitle='My Orders';include 'includes/header.php';?>
<h2>My Orders</h2><?php if(isset($_GET['success'])): ?><div class="alert alert-success">Your order was placed successfully.</div><?php endif; ?>
<div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>Order #</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['items']) ?></td><td>₹<?= number_format($o['total'],2) ?></td><td><?= e($o['status']) ?></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="5">You have not placed any orders yet.</td></tr><?php endif; ?></tbody></table></div>
<?php include 'includes/footer.php'; ?>
