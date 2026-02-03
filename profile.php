<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';
start_secure_session();

if (!is_logged_in()) {
  redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT r.*, q.title 
    FROM results r 
    JOIN quizzes q ON r.quiz_id = q.id 
    WHERE r.user_id = ? 
    ORDER BY r.completed_at DESC
");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/main.css">
  <title>My Profile | QuizPro</title>
</head>

<body>
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">Quiz<span>Pro</span></a>
      <a href="logout.php" class="btn-outline">Logout</a>
    </div>
  </nav>

  <main class="container">
    <h1>Welcome, <?php echo h($_SESSION['username']); ?>!</h1>
    <p class="text-muted">Here is your quiz history:</p>

    <div style="margin-top:2rem;">
      <?php if (count($history) > 0): ?>
        <table style="width:100%; background:white; border-radius:12px; border-collapse:collapse; overflow:hidden;">
          <thead style="background:#f1f5f9;">
            <tr>
              <th style="padding:1rem; text-align:left;">Quiz</th>
              <th style="padding:1rem; text-align:left;">Score</th>
              <th style="padding:1rem; text-align:left;">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($history as $h): ?>
              <tr style="border-top:1px solid var(--border);">
                <td style="padding:1rem; font-weight:600;"><?php echo h($h['title']); ?></td>
                <td style="padding:1rem;"><?php echo $h['score']; ?> / <?php echo $h['total_questions']; ?></td>
                <td style="padding:1rem; color:var(--text-muted); font-size:0.9rem;">
                  <?php echo date('M d, Y', strtotime($h['completed_at'])); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>You haven't taken any quizzes yet!</p>
      <?php endif; ?>
    </div>
  </main>
</body>

</html>