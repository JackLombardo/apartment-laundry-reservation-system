<?php
require_once __DIR__ . "/../config/db.php";

function overlaps(string $startA, string $endA, string $startB, string $endB): bool {
    // Overlap if A starts before B ends AND A ends after B starts
    return (strtotime($startA) < strtotime($endB)) && (strtotime($endA) > strtotime($startB));
}

function slotInputsToDateTimes(string $date, string $start, string $end): array {
    $startDt = $date . " " . $start . ":00";
    $endDt = $date . " " . $end . ":00";
    return [$startDt, $endDt];
}

function validateTimeSlot(string $date, string $start, string $end): array {
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) return [false, "Invalid date format."];
    if (!preg_match("/^\d{2}:\d{2}$/", $start) || !preg_match("/^\d{2}:\d{2}$/", $end)) return [false, "Invalid time format."];
    [$startDt, $endDt] = slotInputsToDateTimes($date, $start, $end);
    if (strtotime($endDt) <= strtotime($startDt)) return [false, "End time must be after start time."];
    return [true, ""];
}

function isMachineBookable(PDO $pdo, int $machineId, string $startDt, string $endDt, ?int $ignoreReservationId = null): array {
    $m = $pdo->prepare("SELECT id, isOutOfOrder FROM machines WHERE id=? LIMIT 1");
    $m->execute([$machineId]);
    $machine = $m->fetch();
    if (!$machine) return [false, "Machine not found."];
    if ((int)$machine["isOutOfOrder"] === 1) return [false, "Machine is out of order."];

    // Maintenance overlap
    $stmt = $pdo->prepare("SELECT id, startTime, endTime FROM maintenanceBlocks WHERE machineId=? AND NOT (endTime <= ? OR startTime >= ?)");
    $stmt->execute([$machineId, $startDt, $endDt]);
    if ($stmt->fetch()) return [false, "Machine is blocked for maintenance during that time."];

    // Reservation overlap (active only)
    if ($ignoreReservationId) {
        $r = $pdo->prepare("SELECT id FROM reservations WHERE machineId=? AND status='active' AND id <> ? AND NOT (endTime <= ? OR startTime >= ?) LIMIT 1");
        $r->execute([$machineId, $ignoreReservationId, $startDt, $endDt]);
    } else {
        $r = $pdo->prepare("SELECT id FROM reservations WHERE machineId=? AND status='active' AND NOT (endTime <= ? OR startTime >= ?) LIMIT 1");
        $r->execute([$machineId, $startDt, $endDt]);
    }
    if ($r->fetch()) return [false, "That time slot is already reserved."];

    return [true, ""];
}

function countActiveReservations(PDO $pdo, int $userId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM reservations WHERE userId=? AND status='active' AND endTime >= NOW()");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    return (int)($row["c"] ?? 0);
}
