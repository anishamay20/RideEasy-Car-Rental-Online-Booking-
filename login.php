<?php
require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
  $stmt->bind_param('s',$_POST['username']); $stmt->execute();
  $a = $stmt->get_result()->fetch_assoc();
  if ($a && password_verify($_POST['password'], $a['password'])) {
    $_SESSION['admin'] = $a['username'];
    header('Location: dashboard.php'); exit;
  }
  $err = 'Invalid credentials.';
}
?>
<!DOCTYPE html><html><head><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="form-box" style="margin-top:60px;max-width:400px">
  <h2>Admin Login</h2>
  <?php if(!empty($err)) echo '<div class="flash error">'.$err.'</div>'; ?>
  <form method="POST">
    <div class="form-group"><label>Username</label><input name="username" required></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn-primary">Login</button>
  </form>
  <p class="small" style="margin-top:10px">Default: admin / admin123</p>
</div>
</body></html>