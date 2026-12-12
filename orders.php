<?php
require '../config/db.php';require '../includes/auth.php';requireAdmin();
$allowed=['Pending','Processing','Completed','Cancelled'];
if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)$_POST['order_id'];$status=$_POST['status']??'';if(in_array($status,$allowed,true)){$s=$pdo->prepare('UPDATE orders SET status=? WHERE id=?');$s->execute([$status,$id]);}header('Location: orders.php');exit;}
$statusFilter=$_GET['status']??'';$q=trim($_GET['q']??'');$page=max(1,(int)($_GET['page']??1));$perPage=10;$offset=($page-1)*$perPage;
$where=[];$params=[];
if(in_array($statusFilter,$allowed,true)){$where[]='o.status=?';$params[]=$statusFilter;}
if($q!==''){$where[]='(u.name LIKE ? OR u.email LIKE ? OR CAST(o.id AS CHAR)=?)';array_push($params,"%$q%","%$q%",$q);}
$clause=$where?' WHERE '.implode(' AND ',$where):'';
$c=$pdo->prepare('SELECT COUNT(*) FROM orders o JOIN users u ON u.id=o.user_id'.$clause);$c->execute($params);$total=(int)$c->fetchColumn();$pages=max(1,(int)ceil($total/$perPage));
$s=$pdo->prepare('SELECT o.*,u.name,u.email FROM orders o JOIN users u ON u.id=o.user_id'.$clause.' ORDER BY o.created_at DESC LIMIT '.$perPage.' OFFSET '.$offset);$s->execute($params);$rows=$s->fetchAll();
$pageTitle='Manage Orders';include '../includes/header.php';?>
<h2>Manage Orders</h2>
<form class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search customer, email or order ID"></div><div class="col-md-4"><select class="form-select" name="status"><option value="">All statuses</option><?php foreach($allowed as $st): ?><option value="<?= e($st) ?>" <?= $statusFilter===$st?'selected':'' ?>><?= e($st) ?></option><?php endforeach; ?></select></div><div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div></form>
<div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Update</th><th>Date</th></tr></thead><tbody>
<?php foreach($rows as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['name']) ?><br><small><?= e($o['email']) ?></small></td><td>₹<?= number_format($o['total'],2) ?></td><td><?= e($o['status']) ?></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>"><select class="form-select form-select-sm" name="status"><?php foreach($allowed as $st): ?><option <?= $o['status']===$st?'selected':'' ?>><?= e($st) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Save</button></form></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6">No orders found.</td></tr><?php endif; ?></tbody></table></div>
<?php if($pages>1): ?><nav><ul class="pagination"><?php for($i=1;$i<=$pages;$i++): ?><li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&status=<?= urlencode($statusFilter) ?>&page=<?= $i ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav><?php endif; ?>
<a href="index.php">Back to dashboard</a><?php include '../includes/footer.php'; ?>
