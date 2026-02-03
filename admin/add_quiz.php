<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';
start_secure_session();

if (!isset($_SESSION['is_admin'])) {
  redirect('../admin_login.php');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $desc = $_POST['desc'];
  $time = $_POST['time'];
  $cat_id = $_POST['category_id'];

  $stmt = $pdo->prepare("INSERT INTO quizzes (title, description, time_limit, category_id) VALUES (?, ?, ?, ?)");
  $stmt->execute([$title, $desc, $time, $cat_id]);
  redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/main.css">
  <title>Create Quiz</title>
</head>

<body>
  <div class="container" style="max-width:600px; margin-top:3rem;">
    <div class="card">
      <h2>Create New Quiz</h2>
      <form method="POST">
        <label>Quiz Title</label>
        <input type="text" name="title" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

        <label>Category</label>
        <select name="category_id" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;">
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo h($cat['name']); ?></option>
          <?php endforeach; ?>
        </select>

        <label>Time Limit (Minutes)</label>
        <input type="number" name="time" value="10" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;">

        <label>Description</label>
        <textarea name="desc" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;"></textarea>

        <button type="submit" class="btn-primary" style="width:100%; border:none; margin-top:1rem; cursor:pointer;">Create Quiz</button>
      </form>
    </div>
  </div>
</body>

</html>