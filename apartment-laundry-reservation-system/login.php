<?php
require_once __DIR__ . "/includes/layout.php";

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!empty($_SESSION["userId"])) {
    if (($_SESSION["role"] ?? "") === "manager") header("Location: managerDashboard.php");
    else header("Location: tenantDashboard.php");
    exit;
}

$msg = $_GET["msg"] ?? "";
$err = $_GET["err"] ?? "";

renderHeader("Login");
?>
<div class="grid two">
  <div class="card">
    <h1>Login</h1>
    <div class="small">Tenant and Manager log in here.</div>

    <?php if ($msg): ?><div class="msg ok"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="msg err"><?php echo h($err); ?></div><?php endif; ?>

    <form method="post" action="actions/loginAction.php" id="loginForm">
      <label>Email</label>
      <input name="email" id="email" type="email" autocomplete="username" required />

      <label>Password</label>
      <input name="password" id="password" type="password" autocomplete="current-password" required />

      <div class="row">
        <button type="submit">Sign in</button>
        <a class="small" href="register.php" style="align-self:center; text-decoration:none; color:var(--accent)">Need an account?</a>
      </div>
    </form>
  </div>

  <div class="card">
    <h1>Quick setup</h1>
    <div class="small">
      1) Import <code>db/schema.sql</code><br/>
      2) Set DB creds in <code>config/config.php</code><br/>
      3) Run <code>php seedUsers.php</code><br/><br/>
      Sample logins:<br/>
      <span class="badge">Tenant</span> tenant1@apt.com / Tenant123!<br/>
      <span class="badge">Manager</span> admin@apt.com / Admin123!
    </div>
  </div>
</div>

<script>
$(function(){
  $("#loginForm").on("submit", function(e){
    const email = $("#email").val().trim();
    const pass = $("#password").val();
    const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    if(!emailOk){
      e.preventDefault();
      alert("Please enter a valid email.");
      return;
    }
    if(pass.length < 8){
      e.preventDefault();
      alert("Password must be at least 8 characters.");
      return;
    }
  });
});
</script>
<?php renderFooter(); ?>
