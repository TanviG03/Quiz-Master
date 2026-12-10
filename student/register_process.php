
<?php
include "../config/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "student";

    // Check if email already exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {

        $message = "This email is already registered!";

    } else {

        // Insert student details
        $sql = "INSERT INTO users (name, email, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Your account has been created successfully!";
            $success = true;
        } else {
            $message = "Registration failed! Please try again.";
        }
    }

} else {
    $message = "Invalid Request!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Status - QuizMaster</title>

    <link rel="stylesheet" href="../assests/css/style.css">

    <style>
        .registration-status {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .status-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .status-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .status-card h1 {
            color: #6840B5;
            margin-bottom: 15px;
        }

        .status-card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .status-btn {
            display: inline-block;
            background: #6840B5;
            color: white;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .status-btn:hover {
            background: #4f2c91;
        }
    </style>
</head>

<body>

<div class="registration-status">

    <div class="status-card">

        <?php if ($success) { ?>

            <div class="status-icon">🎉</div>

            <h1>Registration Successful!</h1>

            <p>
                <?php echo htmlspecialchars($message); ?>
                Welcome to QuizMaster. You can now log in and start attempting quizzes.
            </p>

            <a href="login.php" class="status-btn">
                Go to Student Login
            </a>

        <?php } else { ?>

            <div class="status-icon">⚠️</div>

            <h1>Registration Status</h1>

            <p><?php echo htmlspecialchars($message); ?></p>

            <a href="register.php" class="status-btn">
                Back to Registration
            </a>

        <?php } ?>

    </div>

</div>

</body>
</html>
