<?php
require_once __DIR__ . "/includes/layout.php";

$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";

renderHeader("Register");
?>
<div class="grid two">
  <div class="card">
    <h1>Create Tenant Account</h1>
    <div class="small">Register with name, apartment number, email/phone, and a password.</div>

    <?php if ($msg): ?><div class="msg ok"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="msg err"><?php echo h($err); ?></div><?php endif; ?>

    <form method="post" action="actions/registerAction.php" id="regForm">
      <label>Full Name</label>
      <input name="name" id="name" required placeholder="Jane Doe" />

      <label>Apartment Number</label>
      <input name="aptNumber" id="aptNumber" required placeholder="12B" />

      <label>Email</label>
      <input name="email" id="email" type="email" required placeholder="jane@email.com" />

      <label>Phone</label>
      <input name="phone" id="phone" required placeholder="555-123-4567" />

      <label>Password</label>
      <input name="password" id="password" type="password" required placeholder="At least 8 chars, 1 letter, 1 number" />

      <button type="submit">Create Account</button>
      <div class="small" style="margin-top:10px">
        Already have an account? <a href="login.php" style="color:var(--accent); text-decoration:none">Login</a>
      </div>
    </form>
  </div>

  <div class="card">
    <h1>Validation Rules (regex)</h1>
    <div class="small">
      Email: basic email pattern<br/>
      Phone: digits and dashes allowed (10+ digits)<br/>
      Password: min 8 chars, must contain a letter + number<br/><br/>
      The same validation is done in JavaScript and again on the server.
    </div>
  </div>
</div>

<script>
$(function(){
  $("#regForm").on("submit", function(e){
    const name = $("#name").val().trim();
    const apt = $("#aptNumber").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const pass = $("#password").val();

    const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const phoneOk = /^([\d\s\-\(\)\.\+]{10,})$/.test(phone);
    const passOk = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(pass);
    const nameOk = /^[A-Za-z][A-Za-z\s\-']{1,}$/.test(name);

    if(!nameOk){ e.preventDefault(); alert("Name looks invalid."); return; }
    if(apt.length < 1){ e.preventDefault(); alert("Apartment number required."); return; }
    if(!emailOk){ e.preventDefault(); alert("Invalid email."); return; }
    if(!phoneOk){ e.preventDefault(); alert("Invalid phone."); return; }
    if(!passOk){ e.preventDefault(); alert("Password must be 8+ chars with a letter and a number."); return; }
  });
});
</script>
<?php renderFooter(); ?>
