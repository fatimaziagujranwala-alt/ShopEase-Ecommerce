<?php
include "config/database.php";
if(isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if(
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        strlen($password) >= 8
    ) {
        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
        $stmt = $conn->prepare(
            "INSERT INTO users
            (name, email, password_hash)
            VALUES (?, ?, ?)"
        );
        $stmt->bind_param(
            "sss",
            $name,
            $email,
            $hash
        );
        if($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Email already registered.";
        }
    } else {
        $error = "Please enter valid details.";
    }
}
?>
<h2>Customer Registration</h2>
<?php if(isset($error)) echo e($error); ?>
<form method="POST">
<input type="text" name="name"
placeholder="Full Name" required>
<br><br>
<input type="email" name="email"
placeholder="Email" required>
<br><br>
<input type="password" name="password"
placeholder="Password (8 characters minimum)" minlength="8" required>
<br><br>
<button type="submit" name="register">
Register
</button>
</form>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">