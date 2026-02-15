<?php
require_once __DIR__ . "/includes/layout.php";
requireRole("tenant");
renderHeader("Tenant Dashboard");
?>
<div class="grid two">
  <div class="card">
    <h1>Check Machine Status</h1>
    <div class="small">Pick a date/time, then load availability (AJAX).</div>

    <div class="row">
      <div>
        <label>Date</label>
        <input type="date" id="date" value="<?php echo date("Y-m-d"); ?>" />
      </div>
      <div>
        <label>Start</label>
        <select id="start">
          <?php
            for ($h=6; $h<=22; $h++){
              $t = str_pad((string)$h,2,"0",STR_PAD_LEFT).":00";
              echo "<option value='".h($t)."'>".h($t)."</option>";
            }
          ?>
        </select>
      </div>
      <div>
        <label>End</label>
        <select id="end">
          <?php
            for ($h=7; $h<=23; $h++){
              $t = str_pad((string)$h,2,"0",STR_PAD_LEFT).":00";
              echo "<option value='".h($t)."'>".h($t)."</option>";
            }
          ?>
        </select>
      </div>
    </div>

    <button id="loadBtn" style="margin-top:12px">Load Status</button>
    <div id="statusMsg"></div>
    <div id="statusTable"></div>
  </div>

  <div class="card">
    <h1>Reserve a Machine</h1>
    <div class="small">After loading status, click “Reserve” next to an available machine.</div>
  </div>
</div>

<script>
function badge(status){
  if(status === "available") return '<span class="badge ok">Available</span>';
  if(status === "reserved") return '<span class="badge warn">Reserved</span>';
  if(status === "maintenance") return '<span class="badge err">Maintenance</span>';
  if(status === "out_of_order") return '<span class="badge err">Out of Order</span>';
  return '<span class="badge">Unknown</span>';
}

function renderTable(data){
  let html = '<table><thead><tr><th>Machine</th><th>Type</th><th>Location</th><th>Status</th><th></th></tr></thead><tbody>';
  data.forEach(row => {
    const canReserve = row.status === "available";
    html += '<tr>'
      + '<td>'+row.machineName+'</td>'
      + '<td>'+row.type+'</td>'
      + '<td>'+row.location+'</td>'
      + '<td>'+badge(row.status)+'</td>'
      + '<td>' + (canReserve ? '<button class="reserveBtn" data-id="'+row.id+'">Reserve</button>' : '') + '</td>'
      + '</tr>';
  });
  html += '</tbody></table>';
  $("#statusTable").html(html);
}

function loadStatus(){
  const date = $("#date").val();
  const start = $("#start").val();
  const end = $("#end").val();
  $("#statusMsg").html('');

  $.getJSON("api/getMachineStatus.php", {date, start, end})
    .done(res => {
      if(!res.ok){
        $("#statusMsg").html('<div class="msg err">'+res.error+'</div>');
        $("#statusTable").html('');
        return;
      }
      $("#statusMsg").html('<div class="msg ok">Loaded status for '+date+' '+start+'–'+end+'</div>');
      renderTable(res.data);
    })
    .fail(() => {
      $("#statusMsg").html('<div class="msg err">AJAX failed. Check your server + PHP errors.</div>');
    });
}

$(function(){
  $("#loadBtn").on("click", loadStatus);

  $(document).on("click", ".reserveBtn", function(){
    const machineId = $(this).data("id");
    const date = $("#date").val();
    const start = $("#start").val();
    const end = $("#end").val();

    $.post("api/createReservation.php", {machineId, date, start, end})
      .done(res => {
        try { res = JSON.parse(res); } catch(e) {}
        if(res.ok){
          $("#statusMsg").html('<div class="msg ok">'+res.message+'</div>');
          loadStatus();
        } else {
          $("#statusMsg").html('<div class="msg err">'+res.error+'</div>');
        }
      })
      .fail(() => {
        $("#statusMsg").html('<div class="msg err">Reservation request failed.</div>');
      });
  });

  loadStatus();
});
</script>
<?php renderFooter(); ?>
