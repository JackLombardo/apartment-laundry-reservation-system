<?php
require_once __DIR__ . "/../includes/auth.php";
requireRole("manager");
require_once __DIR__ . "/../config/db.php";

$machineId = (int)($_POST["machineId"] ?? 0);
$startTime = trim($_POST["startTime"] ?? "");
$endTime = trim($_POST["endTime"] ?? "");
$note = trim($_POST["note"] ?? "");

if ($machineId <= 0 || $startTime === "" || $endTime === "") {
    header("Location: ../managerDashboard.php?err=" . urlencode("Missing fields.")); exit;
}

// Normalize datetime-local "YYYY-MM-DDTHH:MM" -> "YYYY-MM-DD HH:MM:SS"
$startTime = str_replace("T", " ", $startTime) . ":00";
$endTime = str_replace("T", " ", $endTime) . ":00";

if (strtotime($endTime) <= strtotime($startTime)) {
    header("Location: ../managerDashboard.php?err=" . urlencode("End must be after start.")); exit;
}

$pdo = db();
$ins = $pdo->prepare("INSERT INTO maintenanceBlocks (machineId, startTime, endTime, note) VALUES (?,?,?,?)");
$ins->execute([$machineId, $startTime, $endTime, $note !== "" ? $note : null]);

header("Location: ../managerDashboard.php?msg=" . urlencode("Maintenance block created."));
exit;
