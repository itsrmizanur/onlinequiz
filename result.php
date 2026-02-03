<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';
start_secure_session();

$score = $_SESSION['score'] ?? 0;
$total = $_SESSION['current_index'] ?? 0;
$quiz_id = $_SESSION['quiz_id'] ?? null;
$user_responses = $_SESSION['user_responses'] ?? [];

// Save to DB if logged in
if (isset($_SESSION['user_id']) && $quiz_id) {
  $stmt = $pdo->prepare("INSERT INTO results (user_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
  $stmt->execute([$_SESSION['user_id'], $quiz_id, $score, $total]);
}

// Fetch questions and options for the review
$review_data = [];
if ($quiz_id) {
  $q_stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
  $q_stmt->execute([$quiz_id]);
  $questions = $q_stmt->fetchAll();

  foreach ($questions as $q) {
    $o_stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
    $o_stmt->execute([$q['id']]);
    $opts = $o_stmt->fetchAll();
    $review_data[] = ['question' => $q, 'options' => $opts];
  }
}

$percentage = ($total > 0) ? round(($score / $total) * 100) : 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/main.css">
  <title>Review Results | QuizPro</title>
</head>

<body>
  <div class="container" style="max-width: 800px; margin-top: 3rem; margin-bottom: 5rem;">

    <div class="result-card" style="margin-bottom: 3rem;">
      <h1>Performance Summary</h1>
      <div class="score-circle"><?php echo $score; ?><span>/<?php echo $total; ?></span></div>
      <p>You scored <?php echo $percentage; ?>%</p>
      <div style="margin-top: 2rem; display: flex; gap: 10px; justify-content: center;">
        <a href="index.php" class="btn-primary" style="text-decoration:none;">Back to Home</a>
        <a href="quiz.php?id=<?php echo $quiz_id; ?>" class="btn-outline" style="text-decoration:none;">Retake Quiz</a>
      </div>
    </div>

    <h2 style="margin-bottom: 1.5rem;">Detailed Review</h2>
    <?php foreach ($review_data as $item):
      $q_id = $item['question']['id'];
      $user_choice = $user_responses[$q_id] ?? null;
    ?>
      <div class="card" style="margin-bottom: 1.5rem; padding: 1.5rem;">
        <p style="font-weight: 700; margin-bottom: 1rem;"><?php echo h($item['question']['question_text']); ?></p>

        <div style="display: grid; gap: 10px;">
          <?php foreach ($item['options'] as $opt):
            $class = '';
            $icon = '';

            if ($opt['is_correct']) {
              $class = 'style="border-color: #10b981; background: #f0fdf4;"';
              $icon = '✅ (Correct)';
            } elseif ($opt['id'] == $user_choice && !$opt['is_correct']) {
              $class = 'style="border-color: #ef4444; background: #fef2f2;"';
              $icon = '❌ (Your Choice)';
            }
          ?>
            <div class="option-label" <?php echo $class; ?> style="cursor: default; pointer-events: none;">
              <span style="flex: 1;"><?php echo h($opt['option_text']); ?></span>
              <small style="font-weight: bold;"><?php echo $icon; ?></small>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</body>

</html>
<?php
// Now clear the session data after the user has seen the review
unset($_SESSION['quiz_started']);
unset($_SESSION['current_index']);
unset($_SESSION['score']);
unset($_SESSION['user_responses']);
?>