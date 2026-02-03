<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';

start_secure_session();

// If already logged in, skip to dashboard
if (is_admin()) {
  redirect('admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_input = trim($_POST['username']);
  $pass_input = $_POST['password'];

  // Search for the admin in the database
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->execute([$user_input]);
  $admin = $stmt->fetch();

  // Verify password against the hash
  if ($admin && password_verify($pass_input, $admin['password'])) {
    $_SESSION['is_admin'] = true;
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['username'];
    redirect('admin/dashboard.php');
  } else {
    $error = "Invalid administrator credentials.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/main.css">
  <title>Admin Login | QuizPro</title>
</head>

<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; background-color: #f1f5f9;">
  <div class="card" style="width:100%; max-width:400px; padding: 2.5rem;">
    <div style="text-align: center; margin-bottom: 2rem;">
      <a href="index.php" class="logo">Quiz<span>Admin</span></a>
      <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">Secure Management Portal</p>
    </div>

    <?php if (isset($error)): ?>
      <div style="background: #fef2f2; color: #b91c1c; padding: 0.8rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.85rem; border: 1px solid #fecaca;">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div style="margin-bottom: 1.2rem;">
        <label style="font-weight: 600; font-size: 0.9rem;">Username</label>
        <input type="text" name="username" style="width:100%; padding:0.8rem; margin-top:0.5rem; border:1px solid var(--border); border-radius:8px;" required placeholder="Enter admin username">
      </div>

      <div style="margin-bottom: 1.5rem;">
        <label style="font-weight: 600; font-size: 0.9rem;">Password</label>
        <input type="password" name="password" style="width:100%; padding:0.8rem; margin-top:0.5rem; border:1px solid var(--border); border-radius:8px;" required placeholder="••••••••">
      </div>

      <button type="submit" class="btn-primary" style="width:100%; border:none; cursor:pointer; font-weight: 600; padding: 1rem;">
        Authorize Access
      </button>
    </form>

    <div style="text-align: center; margin-top: 2rem;">
      <a href="index.php" style="text-decoration: none; color: var(--text-muted); font-size: 0.85rem;">← Return to Main Site</a>
    </div>
  </div>
</body>

</html>