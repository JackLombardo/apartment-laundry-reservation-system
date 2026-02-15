<?php
require_once __DIR__ . "/includes/layout.php";
require_once __DIR__ . "/config/db.php";
requireRole("manager");

$pdo = db();
$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";

// Filters for reservations
$fDate = trim($_GET["date"] ?? "");
$fMachine = (int)($_GET["machineId"] ?? 0);

$machines = $pdo->query("SELECT * FROM machines ORDER BY type, machineName")->fetchAll();

$q = "
  SELECT r.id, r.startTime, r.endTime, r.status, u.name AS tenantName, u.aptNumber, u.email, m.machineName, m.type
  FROM reservations r
  JOIN users u ON u.id = r.userId
  JOIN machines m ON m.id = r.machineId
  WHERE 1=1
";
$params = [];

if ($fMachine > 0) { $q .= " AND m.id=?"; $params[] = $fMachine; }
if ($fDate !== "" && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fDate)) {
  $q .= " AND DATE(r.startTime)=?";
  $params[] = $fDate;
}
$q .= " ORDER BY r.startTime DESC LIMIT 100";

$stmt = $pdo->prepare($q);
$stmt->execute($params);
$resRows = $stmt->fetchAll();

$maint = $pdo->query("
  SELECT mb.id, mb.startTime, mb.endTime, mb.note, m.machineName
  FROM maintenanceBlocks mb
  JOIN machines m ON m.id = mb.machineId
  ORDER BY mb.startTime DESC
  LIMIT 30
")->fetchAll();

renderHeader("Manager Dashboard");
?>
<div class="grid">
  <?php if ($msg): ?><div class="msg ok"><?php echo h($msg); ?></div><?php endif; ?>
  <?php if ($err): ?><div class="msg err"><?php echo h($err); ?></div><?php endif; ?>

  <div class="grid two">
    <div class="card">
      <h1>Manage Machines</h1>

      <h2>Add Machine</h2>
      <form method="post" action="actions/addMachineAction.php" class="grid">
        <div class="row">
          <div>
            <label>Name</label>
            <input name="machineName" required placeholder="Washer 3" />
          </div>
          <div>
            <label>Type</label>
            <select name="type" required>
              <option value="washer">washer</option>
              <option value="dryer">dryer</option>
            </select>
          </div>
        </div>
        <label>Location</label>
        <input name="location" required placeholder="Laundry Room - Back Wall" />
        <button type="submit">Add</button>
      </form>

      <h2 style="margin-top:16px">Existing Machines</h2>
      <table>
        <thead><tr><th>Name</th><th>Type</th><th>Location</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($machines as $m): ?>
            <tr>
              <td><?php echo h($m["machineName"]); ?></td>
              <td><?php echo h($m["type"]); ?></td>
              <td><?php echo h($m["location"]); ?></td>
              <td><?php echo ((int)$m["isOutOfOrder"]===1) ? '<span class="badge err">Out of Order</span>' : '<span class="badge ok">OK</span>'; ?></td>
              <td class="row tight" style="gap:8px">
                <form method="post" action="actions/toggleMachineAction.php">
                  <input type="hidden" name="machineId" value="<?php echo (int)$m["id"]; ?>" />
                  <button type="submit"><?php echo ((int)$m["isOutOfOrder"]===1) ? "Mark OK" : "Mark Out"; ?></button>
                </form>
                <form method="post" action="actions/deleteMachineAction.php" onsubmit="return confirm('Delete this machine?');">
                  <input type="hidden" name="machineId" value="<?php echo (int)$m["id"]; ?>" />
                  <button type="submit" class="danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <h1>Block Time for Maintenance</h1>
      <form method="post" action="actions/addMaintenanceAction.php" class="grid">
        <label>Machine</label>
        <select name="machineId" required>
          <?php foreach ($machines as $m): ?>
            <option value="<?php echo (int)$m["id"]; ?>"><?php echo h($m["machineName"]); ?> (<?php echo h($m["type"]); ?>)</option>
          <?php endforeach; ?>
        </select>

        <div class="row">
          <div>
            <label>Start</label>
            <input type="datetime-local" name="startTime" required />
          </div>
          <div>
            <label>End</label>
            <input type="datetime-local" name="endTime" required />
          </div>
        </div>

        <label>Note (optional)</label>
        <input name="note" placeholder="Repair / inspection" />

        <button type="submit">Create Maintenance Block</button>
      </form>

      <h2 style="margin-top:16px">Recent Maintenance Blocks</h2>
      <table>
        <thead><tr><th>Machine</th><th>Start</th><th>End</th><th>Note</th></tr></thead>
        <tbody>
          <?php foreach ($maint as $mb): ?>
            <tr>
              <td><?php echo h($mb["machineName"]); ?></td>
              <td><?php echo h($mb["startTime"]); ?></td>
              <td><?php echo h($mb["endTime"]); ?></td>
              <td><?php echo h($mb["note"] ?? ""); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <h1>View All Reservations</h1>
    <form method="get" class="row" style="gap:10px">
      <div>
        <label>Date (optional)</label>
        <input type="date" name="date" value="<?php echo h($fDate); ?>" />
      </div>
      <div>
        <label>Machine (optional)</label>
        <select name="machineId">
          <option value="0">All machines</option>
          <?php foreach ($machines as $m): ?>
            <option value="<?php echo (int)$m["id"]; ?>" <?php echo ($fMachine==(int)$m["id"]) ? "selected" : ""; ?>>
              <?php echo h($m["machineName"]); ?> (<?php echo h($m["type"]); ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="align-self:end">
        <button type="submit">Filter</button>
      </div>
    </form>

    <table>
      <thead><tr><th>Tenant</th><th>Machine</th><th>Time</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($resRows as $r): ?>
          <tr>
            <td><?php echo h($r["tenantName"]); ?> (<?php echo h($r["aptNumber"]); ?>)</td>
            <td><?php echo h($r["machineName"]); ?> (<?php echo h($r["type"]); ?>)</td>
            <td><?php echo h($r["startTime"]); ?> → <?php echo h($r["endTime"]); ?></td>
            <td><?php echo h($r["status"]); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php renderFooter(); ?>
