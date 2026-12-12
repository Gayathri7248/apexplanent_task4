<?php
require 'config/db.php'; require 'includes/auth.php';
$pageTitle='Online Bookstore';
$q=trim($_GET['q'] ?? ''); $page=max(1,(int)($_GET['page']??1)); $perPage=6; $offset=($page-1)*$perPage;
$where=' WHERE stock > 0'; $params=[];
if($q!==''){$where.=' AND (name LIKE ? OR description LIKE ?)';$params=["%$q%","%$q%"];}
$count=$pdo->prepare('SELECT COUNT(*) FROM products'.$where);$count->execute($params);$total=(int)$count->fetchColumn();$pages=max(1,(int)ceil($total/$perPage));
$sql='SELECT * FROM products'.$where.' ORDER BY created_at DESC LIMIT '.$perPage.' OFFSET '.$offset;
$stmt=$pdo->prepare($sql);$stmt->execute($params);$products=$stmt->fetchAll();
include 'includes/header.php';
?>
<section class="hero mb-4"><h1>Online Bookstore</h1><p class="mb-0">Discover your next favourite book and order online.</p></section>
<form class="row g-2 mb-4"><div class="col-md-10"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search books by title or description"></div><div class="col-md-2 d-grid"><button class="btn btn-primary">Search</button></div></form>
<div class="row g-4">
<?php foreach($products as $p): ?><div class="col-md-4"><div class="card h-100"><div class="card-body">
<h5><?= e($p['name']) ?></h5><p class="text-muted"><?= e($p['description']) ?></p><div class="price mb-2">₹<?= number_format((float)$p['price'],2) ?></div><small class="text-muted">Available: <?= (int)$p['stock'] ?></small>
<form method="post" action="place_order.php" class="mt-3"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><div class="input-group"><input class="form-control" type="number" name="quantity" min="1" max="<?= (int)$p['stock'] ?>" value="1" required><button class="btn btn-success">Order</button></div></form>
</div></div></div><?php endforeach; ?>
<?php if(!$products): ?><p>No books found.</p><?php endif; ?></div>
<?php if($pages>1): ?><nav class="mt-4"><ul class="pagination"><?php for($i=1;$i<=$pages;$i++): ?><li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav><?php endif; ?>
<?php include 'includes/footer.php'; ?>
