<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/logic.php";
requireRole("tenant");

header("Content-Type: application/json");

$date = trim($_GET["date"] ?? "");
$start = trim($_GET["start"] ?? "");
$end = trim($_GET["end"] ?? "");

[$ok, $err] = validateTimeSlot($date, $start, $end);
if (!$ok) {
    echo json_encode(["ok" => false, "error" => $err]);
    exit;
}

[$startDt, $endDt] = slotInputsToDateTimes($date, $start, $end);
$pdo = db();

$machines = $pdo->query("SELECT id, machineName, type, location, isOutOfOrder FROM machines ORDER BY type, machineName")->fetchAll();

$data = [];
foreach ($machines as $m) {
    $status = "available";
    if ((int)$m["isOutOfOrder"] === 1) {
        $status = "out_of_order";
    } else {
        $mb = $pdo->prepare("SELECT id FROM maintenanceBlocks WHERE machineId=? AND NOT (endTime <= ? OR startTime >= ?) LIMIT 1");
        $mb->execute([(int)$m["id"], $startDt, $endDt]);
        if ($mb->fetch()) {
            $status = "maintenance";
        } else {
            $r = $pdo->prepare("SELECT id FROM reservations WHERE machineId=? AND status='active' AND NOT (endTime <= ? OR startTime >= ?) LIMIT 1");
            $r->execute([(int)$m["id"], $startDt, $endDt]);
            if ($r->fetch()) $status = "reserved";
        }
    }

    $data[] = [
      "id" => (int)$m["id"],
      "machineName" => $m["machineName"],
      "type" => $m["type"],
      "location" => $m["location"],
      "status" => $status
    ];
}

echo json_encode(["ok" => true, "data" => $data]);
