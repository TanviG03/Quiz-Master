
<?php
session_start();

include "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Find admin using email
    $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['role'] = "admin";

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect password! Please try again.";
        }

    } else {
        $message = "Admin not found! Please check your email.";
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

    <title>Admin Login Error - QuizMaster</title>

    <link rel="stylesheet" href="../assests/css/style.css">

    <style>
        .login-error-section {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .login-error-card {
            background: white;
            max-width: 450px;
            width: 100%;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .error-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .login-error-card h1 {
            color: #6840B5;
            margin-bottom: 15px;
        }

        .login-error-card p {
            color: #b42318;
            background: #fdecec;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .try-again-btn {
            display: inline-block;
            background: #6840B5;
            color: white;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .try-again-btn:hover {
            background: #4f2c91;
        }

        .back-home-link {
            display: block;
            margin-top: 20px;
            color: #6840B5;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-error-section">

    <div class="login-error-card">

        <div class="error-icon">⚠️</div>

        <h1>Admin Login Failed!</h1>

        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>

        <a href="login.php" class="try-again-btn">
            Try Again
        </a>

        <a href="../index.php" class="back-home-link">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>
