<?php
include "config/database.php";
$result = $conn->query(
    "SELECT * FROM products
     WHERE is_active = 1"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce Store</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand" href="index.php">
ShopEase
</a>
<button class="navbar-toggler" type="button"
data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">
<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="products.php">Products</a>
</li>
<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>
<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>
</ul>
</div>
</div>
</nav>
<section class="hero text-center">
<h1>Welcome to ShopEase</h1>
<p>Find Your Favourite Products Online</p>
<a href="products.php" class="btn btn-light">
Shop Now
</a>
</section>
<div class="container mt-5">
<h2 class="text-center mb-4">
Our Products
</h2>
<div class="row">
<?php while($row = $result->fetch_assoc()) { ?>
<div class="col-md-4 mb-4">
<div class="card p-3">
<h4><?= e($row['name']) ?></h4>
<p><?= e($row['description']) ?></p>
<h5>Rs. <?= e($row['price']) ?></h5>
<a href="product.php?id=<?= (int)$row['id'] ?>"
class="btn btn-primary">
View Product
</a>
</div>
</div>
<?php } ?>
</div>
</div>
<footer class="bg-dark text-white text-center p-4 mt-5">
<p>© 2026 ShopEase. All Rights Reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>