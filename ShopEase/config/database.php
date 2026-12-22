<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="assets/css/style.css">
<?php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "project_db"
);
if ($conn->connect_error) {
    die("Database Connection Failed");
}
$conn->set_charset("utf8mb4");
session_start();
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>