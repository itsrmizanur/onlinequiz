<?php if (!defined('SECURE_ACCESS')) die('Direct access not permitted'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Quiz Arena | QuizPro</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
  <div class="quiz-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
      <div class="progress-info">Step <?php echo ($current_index + 1); ?> of <?php echo $total_questions; ?></div>
      <div id="timer-wrapper" style="font-weight: 800; color: #ef4444; font-size: 1.2rem;">
        Time Left: <span id="timer" data-seconds="600">10:00</span>
      </div>
    </div>

    <div class="progress-container">
      <div class="progress-bar" style="width: <?php echo $progress; ?>%;"></div>
    </div>

    <div class="question-card">
      <h2 style="margin-bottom: 2rem;"><?php echo h($current_question['question_text']); ?></h2>

      <form action="quiz.php" method="POST" id="quizForm">
        <div class="options-list">
          <?php foreach ($options as $option): ?>
            <label class="option-label">
              <input type="radio" name="answer" value="<?php echo $option['id']; ?>" required>
              <span><?php echo h($option['option_text']); ?></span>
            </label>
          <?php endforeach; ?>
        </div>

        <div style="margin-top: 2rem;">
          <button type="submit" class="btn-primary" style="border:none; cursor:pointer; width: 100%;">
            <?php echo ($current_index + 1 == $total_questions) ? 'Finish & See Results' : 'Next Question →'; ?>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="assets/js/timer.js"></script>
</body>

</html>