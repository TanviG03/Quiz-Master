
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - QuizMaster</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body>

<div class="login-wrapper">

    <div class="login-card">

        <h1>Welcome Back!</h1>

        <p class="login-subtitle">
            Login to continue your quiz journey.
        </p>

        <form action="login_process.php" method="POST">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Login to Account</button>

        </form>

        <p class="register-text">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

        <a href="../index.php" class="back-home">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>
