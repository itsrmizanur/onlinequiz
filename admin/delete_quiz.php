<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';
start_secure_session();

// Security Check: Only admins can delete
if (!isset($_SESSION['is_admin'])) {
  redirect('../admin_login.php');
}

$quiz_id = $_GET['id'] ?? null;

if ($quiz_id) {
  $stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
  $stmt->execute([$quiz_id]);
}

// Redirect back to dashboard with a success message
redirect('dashboard.php?deleted=1');
