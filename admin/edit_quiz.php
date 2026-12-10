
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (!isset($_GET['id'])) {
    die("Invalid Quiz ID!");
}

$quiz_id = (int)$_GET['id'];

// Update Quiz
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject_id = $_POST['subject_id'];
    $quiz_title = $_POST['quiz_title'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];

    $sql = "UPDATE quizzes
            SET subject_id = ?, quiz_title = ?,
                description = ?, duration = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issii",
        $subject_id,
        $quiz_title,
        $description,
        $duration,
        $quiz_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_quizzes.php");
        exit();
    } else {
        echo "Quiz could not be updated!";
    }
}

// Get Existing Quiz
$stmt = mysqli_prepare($conn, "SELECT * FROM quizzes WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$quiz = mysqli_fetch_assoc($result);

if (!$quiz) {
    die("Quiz not found!");
}

// Get Subjects
$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quiz - QuizMaster</title>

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

    <div class="edit-card">

        <p class="dashboard-tag">ADMIN PANEL</p>

        <h1>Edit Quiz</h1>

        <p class="edit-subtitle">
            Update your quiz details below.
        </p>

        <form method="POST" class="edit-form">

            <div class="form-group">
                <label>Select Subject</label>

                <select name="subject_id" required>

                    <?php while ($subject = mysqli_fetch_assoc($subjects)) { ?>

                        <option value="<?php echo $subject['id']; ?>"
                            <?php
                            if ($subject['id'] == $quiz['subject_id']) {
                                echo "selected";
                            }
                            ?>>

                            <?php echo htmlspecialchars($subject['subject_name']); ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Quiz Title</label>

                <input type="text"
                       name="quiz_title"
                       value="<?php echo htmlspecialchars($quiz['quiz_title']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>

                <input type="text"
                       name="description"
                       value="<?php echo htmlspecialchars($quiz['description']); ?>">
            </div>

            <div class="form-group">
                <label>Duration (Minutes)</label>

                <input type="number"
                       name="duration"
                       value="<?php echo $quiz['duration']; ?>"
                       min="1"
                       required>
            </div>

            <button type="submit" class="add-quiz-btn">
                Update Quiz
            </button>

        </form>

        <a href="manage_quizzes.php" class="back-dashboard">
            ← Back to Manage Quizzes
        </a>

    </div>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
