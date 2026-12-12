<?php
require 'config/db.php'; require 'includes/auth.php';
$error='';$success='';
$uid=(int)($_GET['uid']??$_POST['uid']??0);$token=$_GET['token']??$_POST['token']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pw=$_POST['password']??'';$confirm=$_POST['confirm']??'';
 $s=$pdo->prepare('SELECT * FROM password_resets WHERE user_id=? AND used=0 AND expires_at>NOW() ORDER BY id DESC');$s->execute([$uid]);$valid=null;
 foreach($s->fetchAll() as $r){if(password_verify($token,$r['token_hash'])){$valid=$r;break;}}
 if(!$valid)$error='This reset link is invalid or expired.';
 elseif(strlen($pw)<8)$error='Password must contain at least 8 characters.';
 elseif($pw!==$confirm)$error='Passwords do not match.';
 else{$pdo->beginTransaction();$s=$pdo->prepare('UPDATE users SET password=? WHERE id=?');$s->execute([password_hash($pw,PASSWORD_DEFAULT),$uid]);$s=$pdo->prepare('UPDATE password_resets SET used=1 WHERE id=?');$s->execute([$valid['id']]);$pdo->commit();$success='Password updated. You can now log in.';}
}
$pageTitle='Reset Password';include 'includes/header.php';?>
<div class="card form-card"><div class="card-body p-4"><h2>Reset Password</h2>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if($success): ?><div class="alert alert-success"><?= e($success) ?> <a href="login.php">Login</a></div><?php else: ?>
<form method="post"><input type="hidden" name="uid" value="<?= $uid ?>"><input type="hidden" name="token" value="<?= e($token) ?>">
<label class="form-label">New password</label><input class="form-control mb-3" type="password" name="password" minlength="8" required>
<label class="form-label">Confirm password</label><input class="form-control mb-3" type="password" name="confirm" minlength="8" required><button class="btn btn-primary">Update password</button></form><?php endif; ?>
</div></div><?php include 'includes/footer.php'; ?>
