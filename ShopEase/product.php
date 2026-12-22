<?php
include "config/database.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM products
     WHERE id = ? AND is_active = 1"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product Not Found");
}
?>

<!DOCTYPE html>
<html>
<head>

<title><?= e($product['name']) ?></title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="card p-4">

<h1><?= e($product['name']) ?></h1>

<p><?= e($product['description']) ?></p>

<h3>Rs. <?= e($product['price']) ?></h3>

<p>Stock: <?= (int)$product['stock'] ?></p>

<form action="cart.php" method="POST">

<input type="hidden"
name="product_id"
value="<?= (int)$product['id'] ?>">

<input type="number"
name="quantity"
value="1"
min="1"
max="<?= (int)$product['stock'] ?>"
required>

<button class="btn btn-primary">
Add to Cart
</button>

</form>

<a href="products.php"
class="btn btn-secondary mt-3">
Back to Products
</a>

</div>

</div>

</body>
</html>