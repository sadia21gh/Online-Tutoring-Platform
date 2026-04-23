<?php
session_start();

// Database connection
$con = mysqli_connect("localhost", "root", "", "tutoring_db");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = "";

// Handle form submission
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if ($password === $user['password']) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect user based on role
                if ($user['role'] === 'student') {
                    header("Location: dashboard_student.php");
                } elseif ($user['role'] === 'tutor') {
                    header("Location: dashboard_tutor.php");
                } elseif ($user['role'] === 'admin') {
                    header("Location: dashboard_admin.php");
                }
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Tutoring Platform</title>
    <style>
        body {
            font-family: Arial;
            background: #eef;
            text-align: center;
            padding-top: 50px;
        }
        .login-box {
            width: 350px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }
        button {
            padding: 10px 25px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p><a href="register.php">Don't have an account? Register</a></p>
</div>

</body>
</html>
