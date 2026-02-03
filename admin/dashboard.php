<?php
define('SECURE_ACCESS', true);
require_once '../config/db.php';
require_once '../core/functions.php';

start_secure_session();

// THIS IS THE GATEKEEPER:
secure_admin_area();

// The rest of the page only runs if the user is an admin
$quizzes = $pdo->query("SELECT q.*, c.name as category_name 
                        FROM quizzes q 
                        LEFT JOIN categories c ON q.category_id = c.id 
                        ORDER BY q.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/main.css">
  <title>Admin Dashboard</title>
</head>

<body>
  <nav class="navbar">
    <div class="container">
      <a href="dashboard.php" class="logo">Quiz<span>Admin</span></a>
      <div style="display:flex; gap:15px; align-items:center;">
        <a href="../index.php" style="text-decoration:none; color:var(--text-muted); font-size:0.9rem;">View Site</a>
        <a href="../logout.php" class="btn-outline">Logout</a>
      </div>
    </div>
  </nav>

  <main class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
      <h1>Manage Quizzes</h1>
      <div style="display:flex; gap:10px;">
        <a href="manage_categories.php" class="btn-outline" style="text-decoration:none;">Categories</a>
        <a href="add_quiz.php" class="btn-primary" style="text-decoration:none;">+ Create New Quiz</a>
      </div>
    </div>

    <div style="overflow-x:auto;">
      <table style="width:100%; border-collapse: collapse; background:white; border-radius:12px; border:1px solid var(--border); box-shadow: var(--shadow);">
        <thead style="background:#f8fafc;">
          <tr>
            <th style="padding:1.2rem; text-align:left;">Quiz Title</th>
            <th style="padding:1.2rem; text-align:left;">Category</th>
            <th style="padding:1.2rem; text-align:left;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($quizzes as $q): ?>
            <tr style="border-top:1px solid var(--border); transition: 0.2s;">
              <td style="padding:1.2rem;">
                <div style="font-weight:600;"><?php echo h($q['title']); ?></div>
                <div style="font-size:0.8rem; color:var(--text-muted);"><?php echo $q['time_limit']; ?> mins</div>
              </td>
              <td style="padding:1.2rem;"><span class="card-badge"><?php echo h($q['category_name'] ?? 'None'); ?></span></td>
              <td style="padding:1.2rem; display:flex; gap:15px;">
                <a href="add_question.php?quiz_id=<?php echo $q['id']; ?>" style="color:var(--primary); text-decoration:none; font-size:0.9rem; font-weight:600;">Questions</a>
                <a href="edit_quiz.php?id=<?php echo $q['id']; ?>" style="color:#0ea5e9; text-decoration:none; font-size:0.9rem; font-weight:600;">Edit</a>
                <a href="delete_quiz.php?id=<?php echo $q['id']; ?>"
                  onclick="return confirm('Delete this quiz?');"
                  style="color:#ef4444; text-decoration:none; font-size:0.9rem; font-weight:600;">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>

</html>