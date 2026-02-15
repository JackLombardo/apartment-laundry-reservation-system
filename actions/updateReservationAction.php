<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/logic.php";
requireRole("tenant");

$pdo = db();
$userId = (int)$_SESSION["userId"];

$reservationId = (int)($_POST["reservationId"] ?? 0);
$date = trim($_POST["date"] ?? "");
$start = trim($_POST["start"] ?? "");
$end = trim($_POST["end"] ?? "");
$machineId = (int)($_POST["machineId"] ?? 0);

[$ok, $err] = validateTimeSlot($date, $start, $end);
if (!$ok) {
    header("Location: ../myReservations.php?err=" . urlencode($err)); exit;
}
[$startDt, $endDt] = slotInputsToDateTimes($date, $start, $end);

// Confirm reservation belongs to user
$stmt = $pdo->prepare("SELECT id FROM reservations WHERE id=? AND userId=? LIMIT 1");
$stmt->execute([$reservationId, $userId]);
if (!$stmt->fetch()) {
    header("Location: ../myReservations.php?err=" . urlencode("Reservation not found.")); exit;
}

[$bookable, $reason] = isMachineBookable($pdo, $machineId, $startDt, $endDt, $reservationId);
if (!$bookable) {
    header("Location: ../myReservations.php?err=" . urlencode($reason)); exit;
}

$upd = $pdo->prepare("UPDATE reservations SET machineId=?, startTime=?, endTime=? WHERE id=? AND userId=?");
$upd->execute([$machineId, $startDt, $endDt, $reservationId, $userId]);

header("Location: ../myReservations.php?msg=" . urlencode("Reservation updated."));
exit;
