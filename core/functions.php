<?php
if (!defined('SECURE_ACCESS')) die('Direct access not permitted');

/**
 * Starts a session if one hasn't been started yet.
 */
function start_secure_session()
{
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
}

/**
 * Escapes HTML for safe output.
 */
function h($string)
{
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Simple Redirect Helper
 */
function redirect($path)
{
  header("Location: " . $path);
  exit;
}

/**
 * Check if a normal user is logged in
 */
function is_logged_in()
{
  return isset($_SESSION['user_id']);
}

/**
 * Check if the Admin is logged in
 */
function is_admin()
{
  return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Force Admin Authentication
 */
function secure_admin_area()
{
  if (!is_admin()) {
    header("Location: ../admin_login.php");
    exit;
  }
}
