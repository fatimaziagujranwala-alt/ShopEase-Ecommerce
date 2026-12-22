<?php
include "config/database.php";

$result = $conn->query(
    "SELECT * FROM products
     WHERE is_active = 1
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>ShopEase Products</title>
<meta name="viewport"
content="width=device-width, initial-scale=1">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet"
href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand" href="index.php">
ShopEase
</a>

<div class="navbar-nav ms-auto">
<a class="nav-link" href="index.php">Home</a>
<a class="nav-link" href="products.php">Products</a>
<a class="nav-link" href="cart.php">Cart</a>
<a class="nav-link" href="login.php">Login</a>
<a class="nav-link" href="register.php">Register</a>
</div>

</div>
</nav>

<div class="container py-5">

<h1 class="text-center mb-2">
Our Products
</h1>

<p class="text-center text-muted mb-5">
Explore our beautiful collection.
</p>

<div class="row">

<?php while($row = $result->fetch_assoc()) { ?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card h-100">

<?php if (!empty($row['image'])) { ?>

<img
src="assets/images/<?php echo htmlspecialchars($row['image']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($row['name']); ?>">

<?php } ?>

<div class="card-body">

<h4>
<?= htmlspecialchars($row['name']) ?>
</h4>

<p>
<?= htmlspecialchars($row['description']) ?>
</p>

<h5 class="text-primary">
Rs. <?= number_format($row['price'], 2) ?>
</h5>

<a href="product.php?id=<?= (int)$row['id'] ?>"
class="btn btn-primary w-100">

View Details

</a>

</div>
</div>
</div>

<?php } ?>

</div>
</div>

<footer>
<h4>ShopEase</h4>
<p>Shopping Made Simple and Easy.</p>
<p>© 2026 ShopEase. All Rights Reserved.</p>
</footer>

</body>
</html>