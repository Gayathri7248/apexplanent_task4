<?php
require '../config/db.php';require '../includes/auth.php';requireAdmin();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$price=(float)($_POST['price']??0);$stock=(int)($_POST['stock']??0);
if($name===''||$price<0||$stock<0)$error='Enter valid product details.';
else if($id){$s=$pdo->prepare('UPDATE products SET name=?,description=?,price=?,stock=? WHERE id=?');$s->execute([$name,$desc,$price,$stock,$id]);}
else{$s=$pdo->prepare('INSERT INTO products(name,description,price,stock) VALUES(?,?,?,?)');$s->execute([$name,$desc,$price,$stock]);}
if(!$error){header('Location: products.php');exit;}
}
if(isset($_GET['delete'])){$s=$pdo->prepare('DELETE FROM products WHERE id=? AND id NOT IN (SELECT product_id FROM order_items)');$s->execute([(int)$_GET['delete']]);header('Location: products.php');exit;}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM products WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();$pageTitle='Manage Products';include '../includes/header.php';?>
<h2>Manage Products</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="card mb-4"><div class="card-body"><h5><?= $edit?'Edit':'Add' ?> Product</h5>
<form method="post" class="row g-2"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="col-md-4"><input class="form-control" name="name" placeholder="Product name" value="<?= e($edit['name']??'') ?>" required></div>
<div class="col-md-4"><input class="form-control" name="description" placeholder="Description" value="<?= e($edit['description']??'') ?>"></div>
<div class="col-md-2"><input class="form-control" type="number" step="0.01" min="0" name="price" placeholder="Price" value="<?= e($edit['price']??'') ?>" required></div>
<div class="col-md-2"><input class="form-control" type="number" min="0" name="stock" placeholder="Stock" value="<?= e($edit['stock']??'') ?>" required></div>
<div class="col-12"><button class="btn btn-primary">Save Product</button></div></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $p): ?><tr><td><?= e($p['name']) ?></td><td>₹<?= number_format($p['price'],2) ?></td><td><?= (int)$p['stock'] ?></td><td><a href="?edit=<?= (int)$p['id'] ?>">Edit</a> | <a data-confirm="Delete this product?" href="?delete=<?= (int)$p['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div><a href="index.php">Back to dashboard</a><?php include '../includes/footer.php'; ?>
