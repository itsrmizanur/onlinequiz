<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';
start_secure_session();

if (!isset($_SESSION['is_admin'])) {
  redirect('../admin_login.php');
}

$quiz_id = $_GET['quiz_id'] ?? null;
if (!$quiz_id) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $q_text = $_POST['question_text'];
  $options = $_POST['options']; // Array of options
  $correct_index = $_POST['correct_option']; // Index of the correct one

  // 1. Insert Question
  $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text) VALUES (?, ?)");
  $stmt->execute([$quiz_id, $q_text]);
  $new_q_id = $pdo->lastInsertId();

  // 2. Insert Options
  foreach ($options as $index => $text) {
    $is_correct = ($index == $correct_index) ? 1 : 0;
    $opt_stmt = $pdo->prepare("INSERT INTO options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
    $opt_stmt->execute([$new_q_id, $text, $is_correct]);
  }
  $success = "Question added successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/main.css">
  <title>Add Question</title>
</head>

<body>
  <div class="container" style="max-width:600px; margin-top:3rem;">
    <a href="dashboard.php" style="text-decoration:none; color:var(--text-muted);">← Back to Dashboard</a>
    <div class="card" style="margin-top:1rem;">
      <h2>Add New Question</h2>
      <?php if (isset($success)) echo "<p style='color:green; margin:1rem 0;'>$success</p>"; ?>

      <form method="POST">
        <label>Question Text</label>
        <textarea name="question_text" style="width:100%; padding:1rem; margin:0.5rem 0 1.5rem 0; border:1px solid var(--border); border-radius:8px;" required></textarea>

        <p><strong>Options (Check the radio button for the correct answer)</strong></p>
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
            <input type="radio" name="correct_option" value="<?php echo $i; ?>" required>
            <input type="text" name="options[]" placeholder="Option <?php echo $i + 1; ?>" style="flex:1; padding:0.8rem; border:1px solid var(--border); border-radius:8px;" required>
          </div>
        <?php endfor; ?>

        <button type="submit" class="btn-primary" style="width:100%; border:none; margin-top:1rem; cursor:pointer;">Save Question</button>
      </form>
    </div>
  </div>
</body>

</html>