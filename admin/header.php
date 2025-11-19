<?php
// start session and check login for admin area
if(session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - UIBT Portal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">UIBT Portal</a>
    <div class="ms-auto d-flex align-items-center">
      <button id="themeToggle" class="btn btn-sm btn-outline-light me-2">Dark</button>
      <?php if(isset($_SESSION['Ad_name'])): ?>
        <span class="text-white me-3"><?=htmlspecialchars($_SESSION['Ad_name'])?></span>
        <a class="btn btn-sm btn-outline-light" href="logout.php">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">