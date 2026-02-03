<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  // 1. Basic validation
  if (!empty($username) && !empty($email) && !empty($password)) {
    // 2. Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
      $error = "Email already registered!";
    } else {
      // 3. Hash password and Insert
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $ins = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      if ($ins->execute([$username, $email, $hashed_password])) {
        redirect('login.php?registered=1');
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/main.css">
  <title>Join QuizPro</title>
</head>

<body style="display:flex; align-items:center; justify-content:center; min-height:100vh;">
  <div class="card" style="width:100%; max-width:400px;">
    <h2>Create Account</h2>
    <?php if (isset($error)) echo "<p style='color:#ef4444; margin:1rem 0;'>$error</p>"; ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

      <label>Email Address</label>
      <input type="email" name="email" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

      <label>Password</label>
      <input type="password" name="password" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

      <button type="submit" class="btn-primary" style="width:100%; border:none; margin-top:1rem; cursor:pointer;">Sign Up</button>
    </form>
    <p style="margin-top:1.5rem; text-align:center; font-size:0.9rem;">
      Already have an account? <a href="login.php" style="color:var(--primary);">Login here</a>
    </p>
  </div>
</body>

</html>