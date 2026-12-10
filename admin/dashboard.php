
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - QuizMaster</title>

    <link rel="stylesheet" href="../assests/css/style.css">
</head>

<body>

<header class="dashboard-navbar">

    <div class="logo">QuizMaster</div>

    <div class="dashboard-links">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</header>

<main class="admin-dashboard">

    <section class="admin-welcome">

        <p class="dashboard-tag">ADMIN PANEL</p>

        <h1>
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </h1>

        <p>
            Manage your quizzes, questions and keep everything organized.
        </p>

    </section>

    <section class="admin-options">

        <div class="admin-card">

            <div class="admin-card-icon">📚</div>

            <h2>Manage Quizzes</h2>

            <p>
                Add new quizzes, update existing quizzes,
                view quiz details and delete quizzes.
            </p>

            <a href="manage_quizzes.php" class="admin-card-btn">
                Manage Quizzes
            </a>

        </div>

        <div class="admin-card">

            <div class="admin-card-icon">📝</div>

            <h2>Manage Questions</h2>

            <p>
                Add questions, edit existing questions,
                view question details and delete questions.
            </p>

            <a href="manage_questions.php" class="admin-card-btn">
                Manage Questions
            </a>

        </div>

    </section>

</main>

<footer>
    <p>© 2026 QuizMaster | Quiz Management System</p>
</footer>

</body>
</html>
