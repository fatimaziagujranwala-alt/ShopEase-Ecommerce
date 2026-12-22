<?php
include "config/database.php";
$_SESSION = [];
session_destroy();
header("Location: index.php");
exit;
?>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">