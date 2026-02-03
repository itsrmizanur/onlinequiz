<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    redirect('index.php');
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/main.css">
  <title>Login | QuizPro</title>
</head>

<body style="display:flex; align-items:center; justify-content:center; min-height:100vh;">
  <div class="card" style="width:100%; max-width:400px;">
    <h2>Welcome Back</h2>
    <?php if (isset($error)) echo "<p style='color:#ef4444; margin:1rem 0;'>$error</p>"; ?>
    <form method="POST">
      <label>Email</label>
      <input type="email" name="email" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

      <label>Password</label>
      <input type="password" name="password" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

      <button type="submit" class="btn-primary" style="width:100%; border:none; margin-top:1rem; cursor:pointer;">Login</button>
    </form>
    <p style="margin-top:1.5rem; text-align:center; font-size:0.9rem;">
      Don't have an account? <a href="register.php" style="color:var(--primary);">Sign up</a>
    </p>
  </div>
</body>

</html>