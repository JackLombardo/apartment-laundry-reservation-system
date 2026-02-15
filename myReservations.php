<?php
require_once __DIR__ . "/includes/layout.php";
require_once __DIR__ . "/config/db.php";
requireRole("tenant");

$pdo = db();
$userId = (int)$_SESSION["userId"];

$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";

$upcoming = $pdo->prepare("
  SELECT r.id, r.startTime, r.endTime, r.status, m.machineName, m.type
  FROM reservations r
  JOIN machines m ON m.id = r.machineId
  WHERE r.userId=? AND r.status='active' AND r.endTime >= NOW()
  ORDER BY r.startTime ASC
");
$upcoming->execute([$userId]);
$upcomingRows = $upcoming->fetchAll();

$history = $pdo->prepare("
  SELECT r.id, r.startTime, r.endTime, r.status, m.machineName, m.type
  FROM reservations r
  JOIN machines m ON m.id = r.machineId
  WHERE r.userId=? AND (r.status <> 'active' OR r.endTime < NOW())
  ORDER BY r.startTime DESC
  LIMIT 30
");
$history->execute([$userId]);
$historyRows = $history->fetchAll();

$machines = $pdo->query("SELECT id, machineName, type FROM machines WHERE isOutOfOrder=0 ORDER BY type, machineName")->fetchAll();

renderHeader("My Reservations");
?>
<div class="grid two">
  <div class="card">
    <h1>Upcoming Reservations</h1>
    <?php if ($msg): ?><div class="msg ok"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="msg err"><?php echo h($err); ?></div><?php endif; ?>

    <?php if (!$upcomingRows): ?>
      <div class="small">No upcoming reservations.</div>
    <?php else: ?>
      <table>
        <thead><tr><th>Machine</th><th>Time</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($upcomingRows as $r): ?>
            <tr>
              <td><?php echo h($r["machineName"]); ?> (<?php echo h($r["type"]); ?>)</td>
              <td><?php echo h($r["startTime"]); ?> → <?php echo h($r["endTime"]); ?></td>
              <td class="row tight" style="gap:8px">
                <form method="post" action="actions/deleteReservationAction.php" onsubmit="return confirm('Delete this reservation?');">
                  <input type="hidden" name="reservationId" value="<?php echo (int)$r["id"]; ?>" />
                  <button type="submit" class="danger">Delete</button>
                </form>
              </td>
            </tr>
            <tr>
              <td colspan="3">
                <form method="post" action="actions/updateReservationAction.php" class="grid" style="margin-top:8px">
                  <input type="hidden" name="reservationId" value="<?php echo (int)$r["id"]; ?>" />
                  <div class="row">
                    <div>
                      <label>New Date</label>
                      <input type="date" name="date" required value="<?php echo date('Y-m-d', strtotime($r["startTime"])); ?>" />
                    </div>
                    <div>
                      <label>New Start</label>
                      <input type="time" name="start" required value="<?php echo date('H:i', strtotime($r["startTime"])); ?>" />
                    </div>
                    <div>
                      <label>New End</label>
                      <input type="time" name="end" required value="<?php echo date('H:i', strtotime($r["endTime"])); ?>" />
                    </div>
                  </div>
                  <div class="row">
                    <div>
                      <label>New Machine</label>
                      <select name="machineId" required>
                        <?php foreach ($machines as $m): ?>
                          <option value="<?php echo (int)$m["id"]; ?>"><?php echo h($m["machineName"]); ?> (<?php echo h($m["type"]); ?>)</option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div style="align-self:end">
                      <button type="submit">Update Reservation</button>
                    </div>
                  </div>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="card">
    <h1>Reservation History</h1>
    <?php if (!$historyRows): ?>
      <div class="small">No history yet.</div>
    <?php else: ?>
      <table>
        <thead><tr><th>Machine</th><th>Time</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($historyRows as $r): ?>
            <tr>
              <td><?php echo h($r["machineName"]); ?> (<?php echo h($r["type"]); ?>)</td>
              <td><?php echo h($r["startTime"]); ?> → <?php echo h($r["endTime"]); ?></td>
              <td><?php echo h($r["status"]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php renderFooter(); ?>
