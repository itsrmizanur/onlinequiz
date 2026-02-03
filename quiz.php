<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';

start_secure_session();

// 1. Setup Quiz (Using GET ID if available, else default to 1)
$quiz_id = $_GET['id'] ?? ($_SESSION['quiz_id'] ?? 1);

if (!isset($_SESSION['quiz_started']) || (isset($_SESSION['quiz_id']) && $_SESSION['quiz_id'] != $quiz_id)) {
  $_SESSION['quiz_started'] = true;
  $_SESSION['quiz_id'] = $quiz_id;
  $_SESSION['current_index'] = 0;
  $_SESSION['score'] = 0;
  $_SESSION['user_responses'] = []; // To store user's selected option IDs
}

// 2. Fetch All Questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$_SESSION['quiz_id']]);
$questions = $stmt->fetchAll();
$total_questions = count($questions);

// 3. Handle Answer Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $selected_opt = $_POST['answer'] ?? null;
  $current_q_id = $questions[$_SESSION['current_index']]['id'];

  // Save response for review page
  $_SESSION['user_responses'][$current_q_id] = $selected_opt;

  // Check correctness
  $chk = $pdo->prepare("SELECT is_correct FROM options WHERE id = ? AND question_id = ?");
  $chk->execute([$selected_opt, $current_q_id]);
  $is_correct = $chk->fetchColumn();

  if ($is_correct) {
    $_SESSION['score']++;
  }

  $_SESSION['current_index']++;

  if ($_SESSION['current_index'] >= $total_questions) {
    header("Location: result.php");
    exit;
  }
}

$current_index = $_SESSION['current_index'];
$current_question = $questions[$current_index];

$opt_stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
$opt_stmt->execute([$current_question['id']]);
$options = $opt_stmt->fetchAll();

$progress = ($current_index / $total_questions) * 100;

include 'views/quiz_view.php';
