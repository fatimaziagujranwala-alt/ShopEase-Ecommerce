<?php
include "../config/database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$products = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
)->fetch_assoc();

$orders = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc();

$users = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc();

$recent = $conn->query(
    "SELECT * FROM orders ORDER BY id DESC LIMIT 10"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet"
href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark p-3">
    <span class="navbar-brand">ShopEase Admin</span>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
</nav>

<div class="container py-4">

<h1>Welcome, <?= e($_SESSION['admin_name']) ?></h1>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>Total Products</h4>
<h2><?= $products['total'] ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>Total Orders</h4>
<h2><?= $orders['total'] ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<h4>Total Customers</h4>
<h2><?= $users['total'] ?></h2>
</div>
</div>

</div>

<a href="products.php" class="btn btn-primary mt-4">
Manage Products
</a>

<h3 class="mt-5">Recent Orders</h3>

<div class="table-responsive">

<table class="table table-bordered bg-white">

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php while ($row = $recent->fetch_assoc()) { ?>

<tr>

<td><?= (int)$row['id'] ?></td>

<td><?= e($row['customer_name']) ?></td>

<td>Rs. <?= number_format($row['total'], 2) ?></td>

<td><?= e($row['status']) ?></td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>