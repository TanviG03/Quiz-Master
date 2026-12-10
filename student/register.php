
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - QuizMaster</title>
    <link rel="stylesheet" href="../assests/css/style.css">
</head>
<body>

<div class="login-wrapper">

    <div class="login-card">

        <h1>Create Account</h1>

        <p class="login-subtitle">
            Join QuizMaster and start testing your knowledge.
        </p>

        <form action="register_process.php" method="POST">

            <label>Full Name</label>
            <input type="text" name="name"
                   placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Create a password" required>

            <button type="submit">Create Account</button>

        </form>

        <p class="register-text">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

        <a href="../index.php" class="back-home">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>
