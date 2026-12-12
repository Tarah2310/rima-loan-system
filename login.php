<?php
include 'config.php';
if(isset($_POST['login'])){
  $u = trim($_POST['username']); $p = $_POST['password'];
  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $u);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();

  if($user && password_verify($p, $user['password_hash'])){
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    // Map DB role to what your pages expect
    if($user['role']=='credit_officer') $_SESSION['role']="Officer";
    elseif($user['role']=='manager') $_SESSION['role']="Manager";
    elseif($user['role']=='admin') $_SESSION['role']="Admin";
    else $_SESSION['role']=$user['role'];
    header("Location: dashboard.php"); exit();
  } else {
    $err="Wrong username or password";
  }
}
?>
<html><head><title>Login - RIMA MFB</title></head>
<body style="font-family:Arial;max-width:400px;margin:50px auto;padding:20px">
<h2>RIMA MFB - Login</h2>
<?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required style="width:100%;padding:10px"><br><br>
<input type="password" name="password" placeholder="Password" required style="width:100%;padding:10px"><br><br>
<button type="submit" name="login" style="width:100%;padding:12px;background:#006633;color:white;border:none">LOGIN</button>
</form>

<footer style="text-align:center; padding:18px 10px; margin-top:40px; background:#006633; color:white; font-size:14px; line-height:1.6;">
<strong>RIMA Microfinance Bank</strong> - Loan Management System<br>
<span style="font-size:13px; opacity:0.9;">Designed & Developed by TARAH DIGITAL STREAM</span><br>
<span style="font-size:13px;">&copy; 2026 TARAH DIGITAL STREAM. All Rights Reserved.</span>
</footer>
</body></html>