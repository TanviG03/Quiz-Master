
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - QuizMaster</title>

    <link rel="stylesheet" href="../assests/css/style.css">
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-logo">QuizMaster</div>

        <p class="dashboard-tag">ADMIN PANEL</p>

        <h1>Welcome Back!</h1>

        <p class="login-subtitle">
            Login to manage quizzes and questions.
        </p>

        <form action="login_process.php" method="POST">

            <label>Admin Email</label>
            <input type="email" name="email"
                   placeholder="Enter admin email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter admin password" required>

            <button type="submit">Login as Admin</button>

        </form>

        <p class="login-footer">
            <a href="../index.php">← Back to Home</a>
        </p>

    </div>

</div>

</body>
</html>
