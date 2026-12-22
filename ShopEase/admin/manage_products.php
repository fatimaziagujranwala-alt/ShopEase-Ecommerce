<?php
include "../config/database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Add product
if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    if ($name !== "" && $price >= 0 && $stock >= 0) {

        $stmt = $conn->prepare(
            "INSERT INTO products
            (name, description, price, stock)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssdi",
            $name,
            $description,
            $price,
            $stock
        );

        if ($stmt->execute()) {
            $message = "Product added successfully!";
        }
    }
}

// Delete product (soft delete)
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "UPDATE products SET is_active = 0 WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: products.php");
    exit;
}

// Update product
if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    $stmt = $conn->prepare(
        "UPDATE products
         SET name=?, description=?, price=?, stock=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssdii",
        $name,
        $description,
        $price,
        $stock,
        $id
    );

    $stmt->execute();

    header("Location: products.php");
    exit;
}

// Fetch products
$result = $conn->query(
    "SELECT * FROM products
     WHERE is_active = 1
     ORDER BY id DESC"
);

// Fetch selected product for editing
$edit = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<h1>Manage Products</h1>

<?php if ($message): ?>
<div class="alert alert-success">
<?= e($message) ?>
</div>
<?php endif; ?>

<h3><?= $edit ? "Edit Product" : "Add New Product" ?></h3>

<form method="POST">

<input type="hidden"
name="id"
value="<?= (int)($edit['id'] ?? 0) ?>">

<input type="text"
name="name"
class="form-control mb-2"
placeholder="Product Name"
value="<?= e($edit['name'] ?? '') ?>"
required>

<textarea name="description"
class="form-control mb-2"
placeholder="Product Description"><?= e($edit['description'] ?? '') ?></textarea>

<input type="number"
name="price"
class="form-control mb-2"
placeholder="Price"
min="0"
step="0.01"
value="<?= e($edit['price'] ?? '') ?>"
required>

<input type="number"
name="stock"
class="form-control mb-2"
placeholder="Stock"
min="0"
value="<?= e($edit['stock'] ?? '') ?>"
required>

<?php if ($edit): ?>

<button name="update" class="btn btn-success">
Update Product
</button>

<?php else: ?>

<button name="add" class="btn btn-primary">
Add Product
</button>

<?php endif; ?>

</form>

<hr>

<h3>Product List</h3>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= (int)$row['id'] ?></td>

<td><?= e($row['name']) ?></td>

<td>Rs. <?= number_format($row['price'], 2) ?></td>

<td><?= (int)$row['stock'] ?></td>

<td>

<a href="?edit=<?= (int)$row['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="?delete=<?= (int)$row['id'] ?>"
onclick="return confirm('Delete this product?')"
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>
<link rel="stylesheet"
href="../assets/css/style.css">
<a href="dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</body>
</html>