<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? 'ApexPlanet Store';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
 <div class="container">
  <a class="navbar-brand fw-bold" href="index.php">ApexPlanet Store</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <div class="navbar-nav ms-auto">
    <a class="nav-link" href="index.php">Products</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a class="nav-link" href="my_orders.php">My Orders</a>
      <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a class="nav-link" href="admin/index.php">Admin</a><?php endif; ?>
      <span class="navbar-text text-light me-3">Hi, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
      <a class="nav-link" href="logout.php">Logout</a>
    <?php else: ?>
      <a class="nav-link" href="login.php">Login</a><a class="nav-link" href="register.php">Register</a>
    <?php endif; ?>
   </div>
  </div>
 </div>
</nav>
<main class="container py-4">
