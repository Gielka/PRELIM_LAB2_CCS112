<?php
$pageTitle  = $pageTitle  ?? 'Student Record Management System';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Student Record Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar site-nav sticky-top">
  <div class="container-fluid px-3 px-md-4 d-flex justify-content-between align-items-center">
    <a class="navbar-brand m-0" href="index.php">Student Record Management System</a>
    <div class="nav-links d-flex align-items-center gap-1 gap-sm-2">
      <a class="nav-link <?= $activePage === 'records' ? 'active' : '' ?>" href="index.php">Student records</a>
      <a class="nav-link <?= $activePage === 'add' ? 'active' : '' ?>" href="create.php">Add a student</a>
    </div>
  </div>
</nav>
<main class="container py-4 py-md-5">