<?php
require_once __DIR__ . "/../includes/auth.php";
requireRole("manager");
require_once __DIR__ . "/../config/db.php";

$machineId = (int)($_POST["machineId"] ?? 0);
$pdo = db();
$pdo->prepare("DELETE FROM machines WHERE id=?")->execute([$machineId]);

header("Location: ../managerDashboard.php?msg=" . urlencode("Machine deleted."));
exit;
