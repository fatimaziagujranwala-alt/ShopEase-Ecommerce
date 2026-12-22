<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
<?php
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = "";

if (isset($_POST['place_order'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($name === "" || $phone === "" || $address === "") {

        $error = "Please fill all fields.";

    } else {

        $conn->begin_transaction();

        try {

            $total = 0;
            $items = [];

            foreach ($_SESSION['cart'] as $id => $qty) {

                $id = (int)$id;
                $qty = (int)$qty;

                $stmt = $conn->prepare(
                    "SELECT * FROM products
                     WHERE id = ? AND is_active = 1
                     FOR UPDATE"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $p = $stmt->get_result()->fetch_assoc();

                if (!$p || $qty < 1 || $qty > $p['stock']) {
                    throw new Exception("Product stock is insufficient.");
                }

                $total += $p['price'] * $qty;

                $items[] = [$p, $qty];
            }

            $user_id = (int)$_SESSION['user_id'];
            $status = "Pending";

            $stmt = $conn->prepare(
                "INSERT INTO orders
                (user_id, customer_name, phone,
                 address, total, status)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssds",
                $user_id,
                $name,
                $phone,
                $address,
                $total,
                $status
            );

            $stmt->execute();

            $order_id = $conn->insert_id;

            foreach ($items as [$p, $qty]) {

                $product_id = (int)$p['id'];
                $price = (float)$p['price'];

                $stmt = $conn->prepare(
                    "INSERT INTO order_items
                    (order_id, product_id, quantity, unit_price)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iiid",
                    $order_id,
                    $product_id,
                    $qty,
                    $price
                );

                $stmt->execute();

                $stmt = $conn->prepare(
                    "UPDATE products
                     SET stock = stock - ?
                     WHERE id = ?"
                );

                $stmt->bind_param(
                    "ii",
                    $qty,
                    $product_id
                );

                $stmt->execute();
            }

            $conn->commit();

            $_SESSION['cart'] = [];

            header("Location: order_success.php?id=" . $order_id);
            exit;

        } catch (Throwable $e) {

            $conn->rollback();

            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<h1>Checkout</h1>

<p>Payment Method: Cash on Delivery</p>

<?php if ($error): ?>
<div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST">

<label>Full Name</label>
<input type="text" name="name"
class="form-control mb-3" required>

<label>Phone Number</label>
<input type="text" name="phone"
class="form-control mb-3" required>

<label>Address</label>
<textarea name="address"
class="form-control mb-3" required></textarea>

<button type="submit"
name="place_order"
class="btn btn-success">

Place Order

</button>

</form>

</body>
</html>