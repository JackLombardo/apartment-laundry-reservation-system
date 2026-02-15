<?php
require_once __DIR__ . "/../includes/auth.php";
requireRole("tenant");

require_once __DIR__ . "/../config/db.php";
$pdo = db();

$userId = (int)$_SESSION["userId"];
$reservationId = (int)($_POST["reservationId"] ?? 0);

$del = $pdo->prepare("DELETE FROM reservations WHERE id=? AND userId=?");
$del->execute([$reservationId, $userId]);

header("Location: ../myReservations.php?msg=" . urlencode("Reservation deleted."));
exit;
