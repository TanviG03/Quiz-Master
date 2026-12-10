# QuizMaster – Quiz Management System

QuizMaster is a web-based Quiz Management System developed using PHP, MySQL, HTML, CSS, and JavaScript. It allows students to register, log in, attempt quizzes, and view their results. It also provides an admin panel to manage quizzes, questions, and subjects.

## Features

### Student Module
- Student registration and login.
- Student dashboard.
- View available quizzes.
- Attempt quizzes.
- Submit quiz answers.
- View quiz results.

### Admin Module
- Admin login.
- Admin dashboard.
- Manage subjects.
- Create and manage quizzes.
- Add, edit, and delete questions.
- Manage quiz-related information.

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Code Editor:** Visual Studio Code

## Project Structure

```text
Quiz-Master/
│
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   └── ...
│
├── student/
│   ├── dashboard.php
│   ├── login.php
│   ├── register.php
│   └── ...
│
├── assests/
│   └── css/
│       └── style.css
│
├── config/
│   └── db.example.php
│
├── choose_login.php
├── index.php
├── README.md
└── .gitignore
```

## Installation and Setup

Follow these steps to run the project locally.

### 1. Install XAMPP
Download and install XAMPP on your computer.

### 2. Clone the Repository

Open the terminal and run:

```bash
git clone https://github.com/TanviG03/Quiz-Master.git
```

### 3. Move the Project

Move the downloaded `Quiz-Master` folder into the XAMPP `htdocs` directory.

### 4. Start XAMPP

Open XAMPP Control Panel and start:
- Apache
- MySQL

### 5. Create the Database

- Open `http://localhost/phpmyadmin/`.
- Create a database named `quiz_management_system`.
- Import your database SQL file if you have one.

**Note:** The database backup is not included in this public repository. You need to create the required tables before running the application.

### 6. Configure Database Connection

Create a `db.php` file inside the `config` folder.

Add your local database connection details:

```php
<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "quiz_management_system"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
```

Update the username and password according to your MySQL configuration.

### 7. Run the Project

Open your browser and visit:

```text
http://localhost/Quiz-Master/
```

## Learning Outcomes

- Understanding PHP and MySQL integration.
- Implementing CRUD operations.
- Working with database connectivity.
- Implementing user authentication.
- Managing quizzes and questions.
- Understanding frontend and backend development.

## Future Improvements

- Add quiz timer functionality.
- Improve user interface and responsiveness.
- Add more quiz categories.
- Add detailed performance analytics.

## Author

**Tanvi Gupta**

B.Tech – Computer Science and Engineering

Acropolis Institute of Technology and Research, Indore

## License

This project is developed for academic and learning purposes.

