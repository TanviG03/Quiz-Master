
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$sql = "SELECT quizzes.*, subjects.subject_name
        FROM quizzes
        JOIN subjects ON quizzes.subject_id = subjects.id";

$quizzes = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Quizzes - QuizMaster</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body>

<header class="dashboard-navbar">
    <div class="logo">QuizMaster</div>

    <div class="dashboard-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<main class="quiz-page">

    <div class="quiz-heading">
        <p class="dashboard-tag">TEST YOUR KNOWLEDGE</p>
        <h1>Available Quizzes</h1>
        <p>Choose a quiz and challenge yourself!</p>
    </div>

    <div class="quiz-container">

        <?php if (mysqli_num_rows($quizzes) > 0) { ?>

            <?php while ($quiz = mysqli_fetch_assoc($quizzes)) { ?>

                <div class="quiz-card">

                    <div class="quiz-icon">📚</div>

                    <span class="subject-label">
                        <?php echo htmlspecialchars($quiz['subject_name']); ?>
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($quiz['quiz_title']); ?>
                    </h2>

                    <p class="quiz-description">
                        <?php echo htmlspecialchars($quiz['description']); ?>
                    </p>

                    <div class="quiz-duration">
                        <span>⏱️ Duration:</span>
                        <strong><?php echo $quiz['duration']; ?> minutes</strong>
                    </div>

                    <a class="start-quiz-btn"
                       href="attempt_quiz.php?id=<?php echo $quiz['id']; ?>">
                        Start Quiz →
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-quiz">
                <h2>No Quizzes Available</h2>
                <p>Please check again later.</p>
            </div>

        <?php } ?>

    </div>

    <a href="dashboard.php" class="back-dashboard">
        ← Back to Dashboard
    </a>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
