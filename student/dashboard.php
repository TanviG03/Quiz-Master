
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - QuizMaster</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body>

<header class="dashboard-navbar">
    <div class="logo">QuizMaster</div>

    <div class="dashboard-links">
        <a href="my_quizzes.php">Available Quizzes</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<main class="dashboard-main">

    <section class="welcome-card">
        <div>
            <p class="dashboard-tag">STUDENT DASHBOARD</p>

            <h1>
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
            </h1>

            <p>
                Ready to test your knowledge? Choose a quiz
                and start learning today.
            </p>

            <a href="my_quizzes.php" class="primary-btn">
                Explore Available Quizzes →
            </a>
        </div>
    </section>

    <section class="dashboard-section">
        <h2>What would you like to do?</h2>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <div class="card-icon">📚</div>
                <h3>Available Quizzes</h3>
                <p>Explore quizzes and select a subject to test your knowledge.</p>
                <a href="my_quizzes.php">View Quizzes →</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📝</div>
                <h3>Attempt Quiz</h3>
                <p>Answer multiple-choice questions and check your understanding.</p>
                <a href="my_quizzes.php">Start Quiz →</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📊</div>
                <h3>Check Results</h3>
                <p>View your score and percentage after submitting a quiz.</p>
                <a href="my_quizzes.php">Explore Quizzes →</a>
            </div>

        </div>
    </section>

</main>

<footer>
    <p>© 2026 QuizMaster | Student Dashboard</p>
</footer>

</body>
</html>
