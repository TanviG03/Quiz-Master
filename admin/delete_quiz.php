
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (isset($_GET['id'])) {

    $quiz_id = $_GET['id'];

    $sql = "DELETE FROM quizzes WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $quiz_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_quizzes.php");
        exit();
    } else {
        echo "Quiz could not be deleted. It may already have questions or answers.";
    }

} else {
    echo "Invalid Quiz ID!";
}
?>
