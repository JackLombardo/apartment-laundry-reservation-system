<?php
require_once __DIR__ . "/../includes/auth.php";
requireRole("manager");
require_once __DIR__ . "/../config/db.php";

$name = trim($_POST["machineName"] ?? "");
$type = trim($_POST["type"] ?? "");
$location = trim($_POST["location"] ?? "");

if ($name === "" || !in_array($type, ["washer","dryer"], true) || $location === "") {
    header("Location: ../managerDashboard.php?err=" . urlencode("Invalid machine data.")); exit;
}

$pdo = db();
$ins = $pdo->prepare("INSERT INTO machines (machineName, type, location) VALUES (?,?,?)");
$ins->execute([$name, $type, $location]);

header("Location: ../managerDashboard.php?msg=" . urlencode("Machine added."));
exit;
