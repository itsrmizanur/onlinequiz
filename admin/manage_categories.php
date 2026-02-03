<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';
start_secure_session();

if (!isset($_SESSION['is_admin'])) {
  redirect('../admin_login.php');
}

// Handle New Category Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['cat_name'];
  $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
  $stmt->execute([$name]);
  $success = "Category created!";
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/main.css">
  <title>Manage Categories</title>
</head>

<body>
  <div class="container" style="margin-top:3rem;">
    <a href="dashboard.php" style="text-decoration:none; color:var(--text-muted);">← Back to Dashboard</a>

    <div class="card" style="margin-top:1rem;">
      <h2>Categories</h2>
      <form method="POST" style="display:flex; gap:10px; margin:1.5rem 0;">
        <input type="text" name="cat_name" placeholder="New Category Name..." style="flex:1; padding:0.8rem; border:1px solid var(--border); border-radius:8px;" required>
        <button type="submit" class="btn-primary" style="border:none;">Add</button>
      </form>

      <ul style="list-style:none;">
        <?php foreach ($categories as $c): ?>
          <li style="padding:1rem; border-bottom:1px solid var(--border); display:flex; justify-content:space-between;">
            <span><?php echo h($c['name']); ?></span>
            <span class="text-muted" style="font-size:0.8rem;">ID: <?php echo $c['id']; ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</body>

</html>