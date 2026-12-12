<?php
require '../config/db.php'; require '../includes/auth.php'; requireAdmin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0); $title=trim($_POST['title']??'');
 $desc=trim($_POST['description']??''); $status=$_POST['status']??'Pending';
 $due=$_POST['due_date']?:null; $assigned=(int)($_POST['assigned_to']??0) ?: null;
 if($title!==''){
  if($id){$s=$pdo->prepare('UPDATE tasks SET title=?,description=?,status=?,due_date=?,assigned_to=? WHERE id=?');$s->execute([$title,$desc,$status,$due,$assigned,$id]);}
  else{$s=$pdo->prepare('INSERT INTO tasks(title,description,status,due_date,assigned_to) VALUES(?,?,?,?,?)');$s->execute([$title,$desc,$status,$due,$assigned]);}
 }
 header('Location: tasks.php');exit;
}
if(isset($_GET['delete'])){$s=$pdo->prepare('DELETE FROM tasks WHERE id=?');$s->execute([(int)$_GET['delete']]);header('Location: tasks.php');exit;}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM tasks WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$users=$pdo->query("SELECT id,name FROM users ORDER BY name")->fetchAll();
$tasks=$pdo->query("SELECT t.*,u.name AS user_name FROM tasks t LEFT JOIN users u ON u.id=t.assigned_to ORDER BY t.created_at DESC")->fetchAll();
$pageTitle='Manage Tasks';include '../includes/header.php';
?>
<h2>Task Management</h2>
<div class="card mb-4"><div class="card-body"><h5><?= $edit?'Edit':'Create' ?> Task</h5>
<form method="post" class="row g-2"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="col-md-4"><input class="form-control" name="title" placeholder="Task title" value="<?= e($edit['title']??'') ?>" required></div>
<div class="col-md-4"><input class="form-control" name="description" placeholder="Description" value="<?= e($edit['description']??'') ?>"></div>
<div class="col-md-2"><select class="form-select" name="status"><?php foreach(['Pending','In Progress','Completed'] as $st): ?><option <?= ($edit['status']??'Pending')===$st?'selected':'' ?>><?= e($st) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><input class="form-control" type="date" name="due_date" value="<?= e($edit['due_date']??'') ?>"></div>
<div class="col-md-4"><select class="form-select" name="assigned_to"><option value="">Unassigned</option><?php foreach($users as $u): ?><option value="<?= (int)$u['id'] ?>" <?= (int)($edit['assigned_to']??0)===(int)$u['id']?'selected':'' ?>><?= e($u['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><button class="btn btn-primary">Save Task</button></div></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Title</th><th>Assigned to</th><th>Status</th><th>Due</th><th>Actions</th></tr></thead><tbody>
<?php foreach($tasks as $t): ?><tr><td><?= e($t['title']) ?></td><td><?= e($t['user_name']??'Unassigned') ?></td><td><?= e($t['status']) ?></td><td><?= e($t['due_date']??'—') ?></td><td><a href="?edit=<?= (int)$t['id'] ?>">Edit</a> | <a data-confirm="Delete this task?" href="?delete=<?= (int)$t['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div><a href="index.php">Back to dashboard</a>
<?php include '../includes/footer.php'; ?>
