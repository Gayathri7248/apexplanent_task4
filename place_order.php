<?php
require 'config/db.php';require 'includes/auth.php';requireLogin();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}
$productId=(int)($_POST['product_id']??0);$qty=(int)($_POST['quantity']??0);
if($qty<1){header('Location: index.php');exit;}
try{
$pdo->beginTransaction();
$stmt=$pdo->prepare('SELECT * FROM products WHERE id=? FOR UPDATE');$stmt->execute([$productId]);$p=$stmt->fetch();
if(!$p || $p['stock']<$qty) throw new Exception('Insufficient stock or product unavailable.');
$total=$p['price']*$qty;
$stmt=$pdo->prepare("INSERT INTO orders(user_id,total,status) VALUES(?,?,'Pending')");$stmt->execute([$_SESSION['user_id'],$total]);$orderId=$pdo->lastInsertId();
$stmt=$pdo->prepare('INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)');$stmt->execute([$orderId,$productId,$qty,$p['price']]);
$stmt=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?');$stmt->execute([$qty,$productId]);
$pdo->commit();header('Location: my_orders.php?success=1');exit;
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();exit('Could not place order: '.htmlspecialchars($e->getMessage()));}
