<?php
define('SECURE_ACCESS', true);
require_once 'config/db.php';
require_once 'core/functions.php';
start_secure_session();

// 1. Capture Search Term
$search = $_GET['search'] ?? '';

// 2. Fetch Quizzes with Category Names
$query = "SELECT q.*, c.name as category_name 
          FROM quizzes q 
          LEFT JOIN categories c ON q.category_id = c.id";

if (!empty($search)) {
  $query .= " WHERE q.title LIKE :search OR q.description LIKE :search";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['search' => "%$search%"]);
} else {
  $stmt = $pdo->query($query . " ORDER BY q.id DESC");
}
$quizzes = $stmt->fetchAll();

// 3. Fetch Top 5 Leaders (Sum of all correct answers across all quizzes)
$leader_stmt = $pdo->query("
    SELECT u.username, SUM(r.score) as total_points 
    FROM results r 
    JOIN users u ON r.user_id = u.id 
    GROUP BY r.user_id 
    ORDER BY total_points DESC 
    LIMIT 5
");
$leaders = $leader_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QuizPro | Master Your Knowledge</title>
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">Quiz<span>Pro</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Explore</a></li>
        <?php if (is_logged_in()): ?>
          <li><a href="profile.php">My Profile</a></li>
          <li><a href="logout.php" class="btn-outline">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php" class="btn-primary">Join</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <main class="container">
    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 3rem;">

      <section>
        <header class="hero" style="text-align: left; margin-bottom: 2rem;">
          <h1>What do you want to <br><span>learn today?</span></h1>
          <form action="index.php" method="GET" class="search-container" style="margin: 2rem 0 0 0;">
            <input type="text" name="search" placeholder="Search topics..." value="<?php echo h($search); ?>">
            <button type="submit" class="btn-primary">Search</button>
          </form>
        </header>

        <div class="quiz-grid">
          <?php if (count($quizzes) > 0): ?>
            <?php foreach ($quizzes as $quiz): ?>
              <div class="card">
                <div class="card-badge"><?php echo h($quiz['category_name'] ?? 'General'); ?></div>
                <h3><?php echo h($quiz['title']); ?></h3>
                <p><?php echo h($quiz['description']); ?></p>
                <div class="card-footer">
                  <span><?php echo $quiz['time_limit']; ?> Mins</span>
                  <a href="quiz.php?id=<?php echo $quiz['id']; ?>" class="btn-outline">Start</a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No quizzes found.</p>
          <?php endif; ?>
        </div>
      </section>

      <aside>
        <div class="card" style="padding: 1.5rem;">
          <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
            🏆 Leaderboard
          </h3>
          <ul style="list-style: none;">
            <?php if (count($leaders) > 0): ?>
              <?php foreach ($leaders as $index => $leader): ?>
                <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border);">
                  <span>
                    <strong style="color: var(--primary);">#<?php echo $index + 1; ?></strong>
                    <?php echo h($leader['username']); ?>
                  </span>
                  <span class="text-muted" style="font-weight: 600;"><?php echo $leader['total_points']; ?> pts</span>
                </li>
              <?php endforeach; ?>
            <?php else: ?>
              <li class="text-muted">No records yet.</li>
            <?php endif; ?>
          </ul>
        </div>
      </aside>

    </div>
  </main>

  <footer class="footer">
    <p>&copy; 2026 QuizPro. Elevating raw PHP development.</p>
  </footer>

</body>

</html>