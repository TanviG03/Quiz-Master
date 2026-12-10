
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (!isset($_GET['id'])) {
    die("Quiz not selected!");
}

$quiz_id = (int)$_GET['id'];

// Get quiz details
$sql = "SELECT * FROM quizzes WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$quiz_result = mysqli_stmt_get_result($stmt);
$quiz = mysqli_fetch_assoc($quiz_result);

if (!$quiz) {
    die("Quiz not found!");
}

// Get questions
$sql = "SELECT * FROM question WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$questions = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attempt Quiz - QuizMaster</title>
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

<main class="attempt-page">

    <div class="attempt-heading">
        <p class="dashboard-tag">QUIZ IN PROGRESS</p>

        <h1><?php echo htmlspecialchars($quiz['quiz_title']); ?></h1>

        <p>Read each question carefully and select the correct answer.</p>

        <div class="duration-box">
            ⏱️ Quiz Duration:
            <strong><?php echo $quiz['duration']; ?> minutes</strong>
        </div>
    </div>

    <?php if (mysqli_num_rows($questions) > 0) { ?>

        <form action="submit_quiz.php" method="POST">

            <input type="hidden" name="quiz_id"
                   value="<?php echo $quiz_id; ?>">

            <?php
            $count = 1;

            while ($question = mysqli_fetch_assoc($questions)) {
            ?>

                <div class="question-card">

                    <h3>
                        Question <?php echo $count++; ?>
                    </h3>

                    <p class="question-text">
                        <?php echo htmlspecialchars($question['question_text']); ?>
                    </p>

                    <div class="answer-options">

                        <label class="answer-option">
                            <input type="radio"
                                name="answers[<?php echo $question['id']; ?>]"
                                value="A" required>
                            <span>A.</span>
                            <?php echo htmlspecialchars($question['option_a']); ?>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                name="answers[<?php echo $question['id']; ?>]"
                                value="B">
                            <span>B.</span>
                            <?php echo htmlspecialchars($question['option_b']); ?>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                name="answers[<?php echo $question['id']; ?>]"
                                value="C">
                            <span>C.</span>
                            <?php echo htmlspecialchars($question['option_c']); ?>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                name="answers[<?php echo $question['id']; ?>]"
                                value="D">
                            <span>D.</span>
                            <?php echo htmlspecialchars($question['option_d']); ?>
                        </label>

                    </div>

                </div>

            <?php } ?>

            <div class="submit-section">
                <button type="submit" class="submit-quiz-btn">
                    Submit My Quiz
                </button>
            </div>

        </form>

    <?php } else { ?>

        <div class="no-quiz">
            <h2>No Questions Available</h2>
            <p>No questions have been added to this quiz yet.</p>
        </div>

    <?php } ?>

    <a href="my_quizzes.php" class="back-dashboard">
        ← Back to Available Quizzes
    </a>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
