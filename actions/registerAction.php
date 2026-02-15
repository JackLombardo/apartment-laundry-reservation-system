<?php
require_once __DIR__ . "/../config/db.php";

$name = trim($_POST["name"] ?? "");
$aptNumber = trim($_POST["aptNumber"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";

// Server-side regex validation
if (!preg_match("/^[A-Za-z][A-Za-z\s\-']{1,}$/", $name)) {
    header("Location: ../register.php?err=" . urlencode("Invalid name.")); exit;
}
if ($aptNumber === "") {
    header("Location: ../register.php?err=" . urlencode("Apartment number required.")); exit;
}
if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
    header("Location: ../register.php?err=" . urlencode("Invalid email.")); exit;
}
if (!preg_match("/^([\d\s\-\(\)\.\+]{10,})$/", $phone)) {
    header("Location: ../register.php?err=" . urlencode("Invalid phone number.")); exit;
}
if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d).{8,}$/", $password)) {
    header("Location: ../register.php?err=" . urlencode("Password must be 8+ chars and include a letter + number.")); exit;
}

$pdo = db();

// Check unique email
$check = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$check->execute([$email]);
if ($check->fetch()) {
    header("Location: ../register.php?err=" . urlencode("Email already registered."));
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare("INSERT INTO users (name, aptNumber, email, phone, passwordHash, role) VALUES (?,?,?,?,?, 'tenant')");
$ins->execute([$name, $aptNumber, $email, $phone, $hash]);

header("Location: ../login.php?msg=" . urlencode("Account created. Please log in."));
exit;
