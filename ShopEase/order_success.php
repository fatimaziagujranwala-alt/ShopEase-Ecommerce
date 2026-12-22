<?php
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = (int)($_GET['id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM orders
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<?php if ($order) { ?>

<div class="alert alert-success">
    <h1>Order Successful!</h1>

    <p>Your order has been placed successfully.</p>

    <p>Order ID: <?= (int)$order['id'] ?></p>

    <p>Total: Rs. <?= number_format($order['total'], 2) ?></p>

    <p>Status: <?= e($order['status']) ?></p>
</div>

<?php } else { ?>

<div class="alert alert-danger">
    Order not found.
</div>

<?php } ?>

<a href="index.php" class="btn btn-primary">
Back to Home
</a>

</body>
</html>