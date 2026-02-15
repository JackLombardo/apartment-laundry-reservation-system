<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
    header("Location: ../login.php?err=" . urlencode("Invalid email."));
    exit;
}
if (strlen($password) < 8) {
    header("Location: ../login.php?err=" . urlencode("Invalid password."));
    exit;
}

$pdo = db();
$stmt = $pdo->prepare("SELECT id, name, role, passwordHash FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["passwordHash"])) {
    header("Location: ../login.php?err=" . urlencode("Login failed. Check email/password."));
    exit;
}

$_SESSION["userId"] = (int)$user["id"];
$_SESSION["name"] = $user["name"];
$_SESSION["role"] = $user["role"];

if ($user["role"] === "manager") {
    header("Location: ../managerDashboard.php");
} else {
    header("Location: ../tenantDashboard.php");
}
exit;
