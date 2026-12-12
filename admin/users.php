<?php
require '../config/db.php';require '../includes/auth.php';requireAdmin();
$rows=$pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();
$pageTitle='Users';include '../includes/header.php';?>
<h2>Registered Users</h2><div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead><tbody>
<?php foreach($rows as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['created_at']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><a href="index.php">Back to dashboard</a><?php include '../includes/footer.php'; ?>
