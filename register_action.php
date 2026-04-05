<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit();
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$rawPassword = $_POST['password'] ?? '';

if ($fullname === '' || $email === '' || $rawPassword === '') {
    header("Location: register.html?error=missing");
    exit();
}

if (!$conn) {
    header("Location: register.html?error=db");
    exit();
}

$password = password_hash($rawPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $email, $password);

if ($stmt->execute()) {
    header("Location: login.html?registered=1");
    exit();
}

if ($conn->errno === 1062) {
    header("Location: register.html?error=exists");
    exit();
}

header("Location: register.html?error=failed");
exit();
?>
