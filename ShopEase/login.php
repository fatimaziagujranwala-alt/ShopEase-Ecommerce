
<?php
session_start();

include "config/database.php";

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if (password_verify(
            $password,
            $user['password_hash']
        )) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit;
        }
    }

    $error = "Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>ShopEase - Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">

<style>

html, body {
    margin: 0;
    padding: 0;
}

.login-page {
    min-height: 100vh;
    background: #f7f5f8;
}

.navbar {
    background: #57245f;
    padding: 18px 0;
    margin: 0;
}

.navbar-brand {
    font-size: 27px;
    font-weight: bold;
    color: white !important;
}

.login-container {
    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 15px;
}

.login-card {
    background: white;
    width: 100%;
    max-width: 450px;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.10);
}

.login-card h2 {
    text-align: center;
    color: #57245f;
    font-weight: bold;
    margin-bottom: 10px;
}

.login-card p {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

.login-card label {
    font-weight: 600;
    margin-bottom: 8px;
}

.login-card .form-control {
    padding: 13px;
    border-radius: 9px;
}

.login-card .btn-primary {
    background: #57245f;
    border: none;
    padding: 13px;
    font-weight: bold;
    border-radius: 9px;
}

.login-card .btn-primary:hover {
    background: #71357b;
}

.register-link {
    color: #57245f;
    font-weight: bold;
    text-decoration: none;
}

@media(max-width:576px) {
    .login-card {
        padding: 25px;
    }
}

</style>

</head>

<body class="login-page">

<!-- PURPLE NAVBAR -->

<nav class="navbar navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            ShopEase
        </a>

        <a href="register.php"
        class="btn btn-light">
            Create Account
        </a>

    </div>

</nav>

<!-- LOGIN SECTION -->

<div class="container login-container">

    <div class="login-card">

        <h2>Welcome Back!</h2>

        <p>Login to your ShopEase account</p>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Email Address</label>

            <input type="email"
            name="email"
            class="form-control mb-3"
            placeholder="Enter your email"
            required>

            <label>Password</label>

            <input type="password"
            name="password"
            class="form-control mb-4"
            placeholder="Enter your password"
            required>

            <button type="submit"
            name="login"
            class="btn btn-primary w-100">

                Login Now

            </button>

        </form>

        <p class="mt-4 mb-0">

            Don't have an account?

            <a href="register.php"
            class="register-link">
                Register Now
            </a>

        </p>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
