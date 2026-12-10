
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$message = "";

// Add Question
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $quiz_id = $_POST['quiz_id'];
    $question_text = $_POST['question_text'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];

    $sql = "INSERT INTO question
            (quiz_id, question_text, option_a, option_b,
             option_c, option_d, correct_answer)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssss",
        $quiz_id,
        $question_text,
        $option_a,
        $option_b,
        $option_c,
        $option_d,
        $correct_answer
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Question Added Successfully!";
    } else {
        $message = "Question could not be added!";
    }
}

// Get Quizzes
$quizzes = mysqli_query($conn, "SELECT * FROM quizzes");

// Get Questions
$questions = mysqli_query($conn,
    "SELECT question.*, quizzes.quiz_title
     FROM question
     JOIN quizzes ON question.quiz_id = quizzes.id"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - QuizMaster</title>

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

<main class="manage-page">

    <div class="manage-heading">
        <p class="dashboard-tag">ADMIN PANEL</p>
        <h1>Manage Questions</h1>
        <p>Add, update and manage quiz questions easily.</p>
    </div>

    <?php if ($message != "") { ?>
        <div class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <section class="add-quiz-card">

        <h2>+ Add New Question</h2>

        <form method="POST" class="question-form">

            <div class="form-group">
                <label>Select Quiz</label>

                <select name="quiz_id" required>
                    <option value="">Choose Quiz</option>

                    <?php while ($quiz = mysqli_fetch_assoc($quizzes)) { ?>
                        <option value="<?php echo $quiz['id']; ?>">
                            <?php echo htmlspecialchars($quiz['quiz_title']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group full-width">
                <label>Question</label>

                <textarea name="question_text"
                          placeholder="Enter your question"
                          rows="3"
                          required></textarea>
            </div>

            <div class="form-group">
                <label>Option A</label>
                <input type="text" name="option_a"
                       placeholder="Enter option A" required>
            </div>

            <div class="form-group">
                <label>Option B</label>
                <input type="text" name="option_b"
                       placeholder="Enter option B" required>
            </div>

            <div class="form-group">
                <label>Option C</label>
                <input type="text" name="option_c"
                       placeholder="Enter option C" required>
            </div>

            <div class="form-group">
                <label>Option D</label>
                <input type="text" name="option_d"
                       placeholder="Enter option D" required>
            </div>

            <div class="form-group">
                <label>Correct Answer</label>

                <select name="correct_answer" required>
                    <option value="">Select Correct Answer</option>
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                    <option value="D">Option D</option>
                </select>
            </div>

            <button type="submit" class="add-quiz-btn">
                Add Question
            </button>

        </form>

    </section>

    <section class="quiz-list-section">

        <h2>All Questions</h2>

        <div class="question-list">

            <?php if (mysqli_num_rows($questions) > 0) { ?>

                <?php $count = 1; ?>

                <?php while ($question = mysqli_fetch_assoc($questions)) { ?>

                    <div class="question-admin-card">

                        <div class="question-admin-heading">
                            <h3>Question <?php echo $count++; ?></h3>

                            <span class="quiz-label">
                                <?php echo htmlspecialchars($question['quiz_title']); ?>
                            </span>
                        </div>

                        <p class="admin-question-text">
                            <?php echo htmlspecialchars($question['question_text']); ?>
                        </p>

                        <div class="admin-question-options">

                            <p>A. <?php echo htmlspecialchars($question['option_a']); ?></p>
                            <p>B. <?php echo htmlspecialchars($question['option_b']); ?></p>
                            <p>C. <?php echo htmlspecialchars($question['option_c']); ?></p>
                            <p>D. <?php echo htmlspecialchars($question['option_d']); ?></p>

                        </div>

                        <p class="correct-answer">
                            Correct Answer: <?php echo htmlspecialchars($question['correct_answer']); ?>
                        </p>

                        <div class="question-actions">

                            <a href="edit_question.php?id=<?php echo $question['id']; ?>"
                               class="edit-btn">
                                Edit Question
                            </a>

                            <a href="delete_question.php?id=<?php echo $question['id']; ?>"
                               class="delete-btn"
                               onclick="return confirm('Are you sure you want to delete this question?');">
                                Delete Question
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No questions available.</p>

            <?php } ?>

        </div>

    </section>

    <a href="dashboard.php" class="back-dashboard">
        ← Back to Dashboard
    </a>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
