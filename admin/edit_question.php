
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (!isset($_GET['id'])) {
    die("Invalid Question ID!");
}

$id = (int)$_GET['id'];

// Get existing question
$sql = "SELECT * FROM question WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$question = mysqli_fetch_assoc($result);

if (!$question) {
    die("Question not found!");
}

$message = "";

// Update question
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $quiz_id = $_POST['quiz_id'];
    $question_text = $_POST['question_text'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];

    $sql = "UPDATE question SET
            quiz_id = ?,
            question_text = ?,
            option_a = ?,
            option_b = ?,
            option_c = ?,
            option_d = ?,
            correct_answer = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssssi",
        $quiz_id,
        $question_text,
        $option_a,
        $option_b,
        $option_c,
        $option_d,
        $correct_answer,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_questions.php");
        exit();
    } else {
        $message = "Question could not be updated!";
    }
}

$quizzes = mysqli_query($conn, "SELECT * FROM quizzes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question - QuizMaster</title>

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

<main class="edit-page">

    <div class="edit-card question-edit-card">

        <p class="dashboard-tag">ADMIN PANEL</p>

        <h1>Edit Question</h1>

        <p class="edit-subtitle">
            Update question and answer details below.
        </p>

        <?php if ($message != "") { ?>
            <div class="success-message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" class="edit-form">

            <div class="form-group">
                <label>Select Quiz</label>

                <select name="quiz_id" required>

                    <?php while ($quiz = mysqli_fetch_assoc($quizzes)) { ?>

                        <option value="<?php echo $quiz['id']; ?>"
                            <?php if ($quiz['id'] == $question['quiz_id']) echo "selected"; ?>>

                            <?php echo htmlspecialchars($quiz['quiz_title']); ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Question</label>

                <textarea name="question_text"
                          rows="3"
                          required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Option A</label>

                <input type="text" name="option_a"
                       value="<?php echo htmlspecialchars($question['option_a']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Option B</label>

                <input type="text" name="option_b"
                       value="<?php echo htmlspecialchars($question['option_b']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Option C</label>

                <input type="text" name="option_c"
                       value="<?php echo htmlspecialchars($question['option_c']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Option D</label>

                <input type="text" name="option_d"
                       value="<?php echo htmlspecialchars($question['option_d']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Correct Answer</label>

                <select name="correct_answer" required>

                    <option value="A" <?php if ($question['correct_answer'] == 'A') echo "selected"; ?>>Option A</option>

                    <option value="B" <?php if ($question['correct_answer'] == 'B') echo "selected"; ?>>Option B</option>

                    <option value="C" <?php if ($question['correct_answer'] == 'C') echo "selected"; ?>>Option C</option>

                    <option value="D" <?php if ($question['correct_answer'] == 'D') echo "selected"; ?>>Option D</option>

                </select>
            </div>

            <button type="submit" class="add-quiz-btn">
                Update Question
            </button>

        </form>

        <a href="manage_questions.php" class="back-dashboard">
            ← Back to Manage Questions
        </a>

    </div>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
