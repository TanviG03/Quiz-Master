
<?php
session_start();

// Check student login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

// Check whether result ID is present
if (!isset($_GET['id'])) {
    die("Result ID not found!");
}

$result_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch result details
$sql = "SELECT results.*, quizzes.quiz_title
        FROM results
        JOIN quizzes ON results.quiz_id = quizzes.id
        WHERE results.id = ? AND results.users_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $result_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$quiz_result = mysqli_fetch_assoc($result);

// Check result
if (!$quiz_result) {
    die("Result not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result - QuizMaster</title>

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

<main class="result-page">

    <div class="result-card">

        <div class="result-icon">🏆</div>

        <p class="dashboard-tag">QUIZ COMPLETED</p>

        <h1>Congratulations!</h1>

        <p class="result-message">
            You have successfully completed your quiz.
        </p>

        <h2 class="result-quiz-title">
            <?php echo htmlspecialchars($quiz_result['quiz_title']); ?>
        </h2>

        <div class="result-percentage">
            <span>Your Percentage</span>

            <h2>
                <?php echo number_format($quiz_result['percentage'], 2); ?>%
            </h2>
        </div>

        <div class="result-details">

            <div class="result-item">
                <span>Total Questions</span>
                <h3><?php echo $quiz_result['total_questions']; ?></h3>
            </div>

            <div class="result-item">
                <span>Correct Answers</span>
                <h3><?php echo $quiz_result['correct_answers']; ?></h3>
            </div>

            <div class="result-item">
                <span>Your Score</span>
                <h3><?php echo $quiz_result['score']; ?></h3>
            </div>

        </div>

        <div class="result-buttons">

            <a href="my_quizzes.php" class="result-primary-btn">
                Attempt Another Quiz
            </a>

            <a href="dashboard.php" class="result-secondary-btn">
                Back to Dashboard
            </a>

        </div>

    </div>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
