
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$message = "";

// Add Quiz
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject_id = $_POST['subject_id'];
    $quiz_title = $_POST['quiz_title'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];

    $sql = "INSERT INTO quizzes
            (subject_id, quiz_title, description, duration)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issi",
        $subject_id,
        $quiz_title,
        $description,
        $duration
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Quiz Added Successfully!";
    } else {
        $message = "Error: Quiz could not be added.";
    }
}

// Get Subjects
$subjects = mysqli_query($conn, "SELECT * FROM subjects");

// Get Quizzes
$quizzes = mysqli_query($conn,
    "SELECT quizzes.*, subjects.subject_name
     FROM quizzes
     JOIN subjects ON quizzes.subject_id = subjects.id"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quizzes - QuizMaster</title>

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
        <h1>Manage Quizzes</h1>
        <p>Create and manage all your quizzes from one place.</p>
    </div>

    <?php if ($message != "") { ?>
        <div class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <section class="add-quiz-card">

        <h2>+ Add New Quiz</h2>

        <form method="POST" class="quiz-form">

            <div class="form-group">
                <label>Select Subject</label>

                <select name="subject_id" required>
                    <option value="">Choose Subject</option>

                    <?php while ($subject = mysqli_fetch_assoc($subjects)) { ?>
                        <option value="<?php echo $subject['id']; ?>">
                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Quiz Title</label>

                <input type="text"
                       name="quiz_title"
                       placeholder="Enter quiz title"
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>

                <input type="text"
                       name="description"
                       placeholder="Enter quiz description">
            </div>

            <div class="form-group">
                <label>Duration (Minutes)</label>

                <input type="number"
                       name="duration"
                       placeholder="Enter duration"
                       min="1"
                       required>
            </div>

            <button type="submit" class="add-quiz-btn">
                Add Quiz
            </button>

        </form>

    </section>

    <section class="quiz-list-section">

        <h2>Available Quizzes</h2>

        <div class="quiz-table-wrapper">

            <table class="quiz-table">

                <thead>
                    <tr>
                        <th>Quiz Title</th>
                        <th>Subject</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($quizzes) > 0) { ?>

                        <?php while ($quiz = mysqli_fetch_assoc($quizzes)) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($quiz['quiz_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($quiz['subject_name']); ?>
                                </td>

                                <td>
                                    <?php echo $quiz['duration']; ?> min
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($quiz['description']); ?>
                                </td>

                                <td class="quiz-actions">

                                    <a href="edit_quiz.php?id=<?php echo $quiz['id']; ?>"
                                       class="edit-btn">
                                        Edit
                                    </a>

                                    <a href="delete_quiz.php?id=<?php echo $quiz['id']; ?>"
                                       class="delete-btn"
                                       onclick="return confirm('Are you sure you want to delete this quiz?');">
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5">No quizzes available.</td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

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
