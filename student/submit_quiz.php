
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid Request!");
}

$user_id = $_SESSION['user_id'];
$quiz_id = (int)$_POST['quiz_id'];
$answers = $_POST['answers'] ?? array();

// Get correct answers for this quiz
$sql = "SELECT id, correct_answer
        FROM question
        WHERE quiz_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$total_questions = mysqli_num_rows($result);
$correct_answers = 0;

if ($total_questions == 0) {
    die("No questions found!");
}

$question_data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $question_data[$row['id']] = $row['correct_answer'];
}

// Check whether all questions are answered
if (count($answers) != $total_questions) {
    die("Please answer all questions!");
}

// Start database transaction
mysqli_begin_transaction($conn);

try {

    foreach ($question_data as $question_id => $correct_answer) {

        $selected_answer = $answers[$question_id] ?? "";

        if (!in_array($selected_answer, ['A', 'B', 'C', 'D'], true)) {
            throw new Exception("Invalid answer!");
        }

        // Compare selected answer with correct answer
        if ($selected_answer == $correct_answer) {
            $correct_answers++;
        }

        // Save student answer
        $sql = "INSERT INTO answers
                (user_id, quiz_id, question_id, selected_answer)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiis",
            $user_id,
            $quiz_id,
            $question_id,
            $selected_answer
        );

        mysqli_stmt_execute($stmt);
    }

    // Calculate percentage
    $score = $correct_answers;
    $percentage = ($correct_answers / $total_questions) * 100;

    // Save final result
   $sql = "INSERT INTO results
        (users_id, quiz_id, total_questions,
         correct_answers, score, percentage)
        VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiiiid",
        $user_id,
        $quiz_id,
        $total_questions,
        $correct_answers,
        $score,
        $percentage
    );

    mysqli_stmt_execute($stmt);

    $result_id = mysqli_insert_id($conn);

    mysqli_commit($conn);

    header("Location: result.php?id=" . $result_id);
    exit();

} catch (Exception $e) {

    mysqli_rollback($conn);
    die("Quiz submission failed: " . htmlspecialchars($e->getMessage()));

}
?>
