<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/logic.php";
requireRole("tenant");

header("Content-Type: application/json");

$machineId = (int)($_POST["machineId"] ?? 0);
$date = trim($_POST["date"] ?? "");
$start = trim($_POST["start"] ?? "");
$end = trim($_POST["end"] ?? "");

if ($machineId <= 0) {
    echo json_encode(["ok" => false, "error" => "Invalid machine."]); exit;
}

[$ok, $err] = validateTimeSlot($date, $start, $end);
if (!$ok) {
    echo json_encode(["ok" => false, "error" => $err]); exit;
}
[$startDt, $endDt] = slotInputsToDateTimes($date, $start, $end);

$pdo = db();
$userId = (int)$_SESSION["userId"];

// Optional fairness rule
if (countActiveReservations($pdo, $userId) >= MAX_ACTIVE_RESERVATIONS_PER_TENANT) {
    echo json_encode(["ok" => false, "error" => "Reservation limit reached (" . MAX_ACTIVE_RESERVATIONS_PER_TENANT . ")."]); exit;
}

[$bookable, $reason] = isMachineBookable($pdo, $machineId, $startDt, $endDt);
if (!$bookable) {
    echo json_encode(["ok" => false, "error" => $reason]); exit;
}

$ins = $pdo->prepare("INSERT INTO reservations (userId, machineId, startTime, endTime, status) VALUES (?,?,?,?, 'active')");
$ins->execute([$userId, $machineId, $startDt, $endDt]);

echo json_encode(["ok" => true, "message" => "Reservation created for $date $start–$end."]);
