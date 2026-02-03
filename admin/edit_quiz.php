<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';
start_secure_session();

if (!isset($_SESSION['is_admin'])) {
  redirect('../admin_login.php');
}

$quiz_id = $_GET['id'] ?? null;
if (!$quiz_id) redirect('dashboard.php');

// 1. Fetch current quiz data
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) redirect('dashboard.php');

// 2. Fetch categories for the dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// 3. Handle Update Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $desc = $_POST['desc'];
  $time = $_POST['time'];
  $cat_id = $_POST['category_id'];

  $update = $pdo->prepare("UPDATE quizzes SET title = ?, description = ?, time_limit = ?, category_id = ? WHERE id = ?");
  if ($update->execute([$title, $desc, $time, $cat_id, $quiz_id])) {
    $success = "Quiz updated successfully!";
    // Refresh local data for the form
    $quiz['title'] = $title;
    $quiz['description'] = $desc;
    $quiz['time_limit'] = $time;
    $quiz['category_id'] = $cat_id;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/main.css">
  <title>Edit Quiz | <?php echo h($quiz['title']); ?></title>
</head>

<body>
  <div class="container" style="max-width:600px; margin-top:3rem;">
    <a href="dashboard.php" style="text-decoration:none; color:var(--text-muted);">← Back to Dashboard</a>

    <div class="card" style="margin-top:1rem;">
      <h2>Edit Quiz Settings</h2>
      <?php if (isset($success)) echo "<p style='color:#10b981; margin:1rem 0;'>$success</p>"; ?>

      <form method="POST">
        <label>Quiz Title</label>
        <input type="text" name="title" value="<?php echo h($quiz['title']); ?>" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;" required>

        <label>Category</label>
        <select name="category_id" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;">
          <option value="">None</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo ($quiz['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
              <?php echo h($cat['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label>Time Limit (Minutes)</label>
        <input type="number" name="time" value="<?php echo $quiz['time_limit']; ?>" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px;">

        <label>Description</label>
        <textarea name="desc" style="width:100%; padding:0.8rem; margin:0.5rem 0 1rem 0; border:1px solid var(--border); border-radius:8px; min-height:100px;"><?php echo h($quiz['description']); ?></textarea>

        <button type="submit" class="btn-primary" style="width:100%; border:none; margin-top:1rem; cursor:pointer;">Update Quiz Settings</button>
      </form>
    </div>
  </div>
</body>

</html>