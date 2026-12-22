<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
<?php
include "config/database.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['quantity'] ?? 1);

    $stmt = $conn->prepare(
        "SELECT stock FROM products
         WHERE id = ? AND is_active = 1"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();

    if ($product && $qty > 0 && $product['stock'] > 0) {

        $_SESSION['cart'][$id] =
            min(
                $product['stock'],
                ($_SESSION['cart'][$id] ?? 0) + $qty
            );
    }

    header("Location: cart.php");
    exit;
}

// Remove product
if (isset($_GET['remove'])) {

    $id = (int)$_GET['remove'];

    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $qty) {

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $p = $stmt->get_result()->fetch_assoc();

    if ($p && $p['is_active'] && $p['stock'] > 0) {

        $qty = min((int)$qty, (int)$p['stock']);

        $p['quantity'] = $qty;
        $p['subtotal'] = $qty * $p['price'];

        $total += $p['subtotal'];

        $items[] = $p;

    } else {
        unset($_SESSION['cart'][$id]);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<h1>My Shopping Cart</h1>

<?php if (empty($items)) { ?>

<p>Your cart is empty.</p>

<?php } else { ?>

<table class="table table-bordered">

<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>

<?php foreach ($items as $item) { ?>

<tr>

<td><?= e($item['name']) ?></td>

<td>Rs. <?= number_format($item['price'], 2) ?></td>

<td><?= $item['quantity'] ?></td>

<td>Rs. <?= number_format($item['subtotal'], 2) ?></td>

<td>
<a href="cart.php?remove=<?= (int)$item['id'] ?>"
class="btn btn-danger btn-sm">
Remove
</a>
</td>

</tr>

<?php } ?>

</table>

<h3>Total: Rs. <?= number_format($total, 2) ?></h3>

<a href="checkout.php" class="btn btn-primary">
Proceed to Checkout
</a>

<?php } ?>

<a href="products.php" class="btn btn-secondary">
Continue Shopping
</a>

</body>
</html>