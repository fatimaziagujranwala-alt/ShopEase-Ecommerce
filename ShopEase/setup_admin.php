<?php

include "config/database.php";

$message = "";

if (isset($_POST['create'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        strlen($password) >= 10
    ) {

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            "INSERT INTO admins
            (name, email, password_hash)
            VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "sss",
            $name,
            $email,
            $hash
        );

        if ($stmt->execute()) {

            $message = "Admin account created successfully. Delete this setup file now.";

        } else {

            $message = "Email already exists or account could not be created.";

        }

    } else {

        $message = "Please enter valid details and a password of at least 10 characters.";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>
    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-5">

<div class="card p-4 mx-auto" style="max-width:450px">

<h2>Create Admin Account</h2>

<?php if ($message): ?>
<div class="alert alert-info">
<?= e($message) ?>
</div>
<?php endif; ?>

<form method="POST">

<input type="text"
name="name"
class="form-control mb-3"
placeholder="Admin Name"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Admin Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password (10 characters minimum)"
minlength="10"
required>

<button name="create"
class="btn btn-primary w-100">

Create Admin

</button>

</form>

</div>

</body>
</html>