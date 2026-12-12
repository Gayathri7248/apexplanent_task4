<?php
require 'config/db.php'; require 'includes/auth.php';
$message='If the account exists, a reset link has been generated for this demo.';
$demoLink='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??'');$s=$pdo->prepare('SELECT id FROM users WHERE email=?');$s->execute([$email]);$u=$s->fetch();
 if($u){
  $token=bin2hex(random_bytes(32));$hash=password_hash($token,PASSWORD_DEFAULT);
  $s=$pdo->prepare('INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES(?,?,DATE_ADD(NOW(),INTERVAL 30 MINUTE))');$s->execute([$u['id'],$hash]);
  $demoLink='reset_password.php?uid='.(int)$u['id'].'&token='.urlencode($token);
 }
}
$pageTitle='Forgot Password';include 'includes/header.php';?>
<div class="card form-card"><div class="card-body p-4"><h2>Forgot Password</h2><p><?= e($message) ?></p>
<form method="post"><label class="form-label">Registered email</label><input class="form-control mb-3" type="email" name="email" required><button class="btn btn-primary">Generate reset link</button></form>
<?php if($demoLink): ?><div class="alert alert-warning mt-3">Local demo reset link (in production, email this link instead):<br><a href="<?= e($demoLink) ?>">Reset password</a></div><?php endif; ?>
</div></div><?php include 'includes/footer.php'; ?>
