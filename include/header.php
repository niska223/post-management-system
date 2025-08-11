<?php
if (!defined('HEADER_INCLUDED')) {
    define('HEADER_INCLUDED', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="include/style.css" rel="stylesheet">
  <link href="include/pink-theme.css" rel="stylesheet">
  <style>
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 1.5rem;
    }
    .navbar {
      background: linear-gradient(90deg, #ff6fcb 0%, #ffb6ea 100%) !important;
      box-shadow: 0 2px 8px rgba(255,111,203,0.08);
    }
    .navbar .nav-link, .navbar .navbar-brand {
      color: #fff !important;
    }
    .navbar .nav-link.active {
      font-weight: 600;
      text-decoration: underline;
    }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2" href="home.php">
      <img src="https://img.icons8.com/ios-filled/32/ffffff/edit-property.png" alt="Logo" style="width:32px;"> Post Management
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php">Posts</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-3">
<?php } ?>
