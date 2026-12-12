<?php
require 'config/db.php'; require 'includes/auth.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$email=trim($_POST['email']??'');$password=$_POST['password']??'';
$stmt=$pdo->prepare('SELECT * FROM users WHERE email=?');$stmt->execute([$email]);$u=$stmt->fetch();
if($u && password_verify($password,$u['password'])){
session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['name']=$u['name'];$_SESSION['role']=$u['role'];$upd=$pdo->prepare('UPDATE users SET last_login=NOW() WHERE id=?');$upd->execute([$u['id']]);
header('Location: '.($u['role']==='admin'?'admin/index.php':'index.php'));exit;
}else{$error='Invalid email or password.';}
}
$pageTitle='Login';include 'includes/header.php'; ?>
<div class="card form-card"><div class="card-body p-4"><h2>Login</h2>
<?php if(isset($_GET['registered'])): ?><div class="alert alert-success">Registration successful. Please log in.</div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required>
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
<button class="btn btn-primary w-100">Login</button></form><p class="mt-3 mb-0">New user? <a href="register.php">Register</a></p>
<p class="mt-2"><a href="forgot_password.php">Forgot password?</a></p></div></div>
<?php include 'includes/footer.php'; ?>
