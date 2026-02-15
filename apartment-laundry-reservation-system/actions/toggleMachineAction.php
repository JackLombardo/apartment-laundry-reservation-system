<?php
require_once __DIR__ . "/../includes/auth.php";
requireRole("manager");
require_once __DIR__ . "/../config/db.php";

$machineId = (int)($_POST["machineId"] ?? 0);
$pdo = db();

$pdo->prepare("UPDATE machines SET isOutOfOrder = 1 - isOutOfOrder WHERE id=?")->execute([$machineId]);

header("Location: ../managerDashboard.php?msg=" . urlencode("Machine status updated."));
exit;
