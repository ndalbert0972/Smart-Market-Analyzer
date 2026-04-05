<?php
session_start();
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.html?error=missing");
    exit();
}

if (!$conn) {
    header("Location: login.html?error=db");
    exit();
}

$stmt = $conn->prepare("SELECT fullname, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['user'] = $row['fullname'];
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit();
    }

    header("Location: login.html?error=invalid");
    exit();
}

header("Location: login.html?error=notfound");
exit();
?>
