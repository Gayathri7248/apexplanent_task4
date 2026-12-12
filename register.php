<?php
require 'config/db.php'; require 'includes/auth.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8){$error='Enter a name, valid email and password with at least 8 characters.';}
else{
try{$stmt=$pdo->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');$stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);header('Location: login.php?registered=1');exit;}
catch(PDOException $e){$error='This email may already be registered.';}
}}
$pageTitle='Register'; include 'includes/header.php'; ?>
<div class="card form-card"><div class="card-body p-4"><h2>Create account</h2>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label class="form-label">Full name</label><input class="form-control mb-3" name="name" required>
<label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required>
<label class="form-label">Password (minimum 8 characters)</label><input class="form-control mb-3" type="password" name="password" minlength="8" required>
<button class="btn btn-primary w-100">Register</button></form><p class="mt-3 mb-0">Already registered? <a href="login.php">Login</a></p></div></div>
<?php include 'includes/footer.php'; ?>
