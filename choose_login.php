
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Choose Login - QuizMaster</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6840B5, #A78BFA);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-choice-card {
            background: white;
            width: 100%;
            max-width: 650px;
            padding: 40px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        h1 {
            color: #6840B5;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .role-container {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .role-card {
            flex: 1;
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 25px 15px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }

        .role-card:hover {
            border-color: #6840B5;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(104,64,181,0.15);
        }

        .role-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .role-card h2 {
            color: #6840B5;
            margin-bottom: 10px;
        }

        .role-card p {
            color: #777;
            font-size: 14px;
        }

        .home-link {
            display: inline-block;
            margin-top: 30px;
            color: #6840B5;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 500px) {
            .role-container {
                flex-direction: column;
            }

            .login-choice-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-choice-card">

        <h1>QuizMaster</h1>

        <p class="subtitle">
            Welcome! Please select your login type.
        </p>

        <div class="role-container">

            <a href="admin/login.php" class="role-card">

                <div class="role-icon">🛡️</div>

                <h2>Admin</h2>

                <p>Login to manage quizzes and questions.</p>

            </a>

            <a href="student/login.php" class="role-card">

                <div class="role-icon">🎓</div>

                <h2>Student</h2>

                <p>Login to attempt quizzes and view results.</p>

            </a>

        </div>

        <a href="index.php" class="home-link">
            ← Back to Home
        </a>

    </div>

</body>
</html>
