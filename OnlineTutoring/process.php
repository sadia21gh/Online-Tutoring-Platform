<?php
session_start();

if (isset($_POST['submit'])) {
    // Get form data
    $uname = filter_var(trim($_POST["uname"]), FILTER_SANITIZE_EMAIL);
    $pass = $_POST["pass"];
    $cpass = $_POST["cpass"];
    $role = $_POST["role"];

    // Validate
    if (empty($uname) || empty($pass) || empty($cpass)) {
        echo "All fields are required.";
        header("refresh:2; url=register.php");
        exit();
    }

    if (!filter_var($uname, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        header("refresh:2; url=register.php");
        exit();
    }

    if ($pass !== $cpass) {
        echo "Passwords do not match.";
        header("refresh:2; url=register.php");
        exit();
    }

    // Hash the password
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // DB connection
    require_once 'db_connect.php';

    // Insert user
    $stmt = $con->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $uname, $uname, $hashed_pass, $role); // email used as username and email

    if ($stmt->execute()) {
        $_SESSION["username"] = $uname;
        $_SESSION["role"] = $role;

        echo "Registration successful. Redirecting...";
        switch ($role) {
            case 'admin':
                header("refresh:2; url=dashboard_admin.php");
                break;
            case 'student':
                header("refresh:2; url=dashboard_student.php");
                break;
            case 'tutor':
                header("refresh:2; url=dashboard_tutor.php");
                break;
        }
    } else {
        echo "Registration failed. Try again.";
        header("refresh:2; url=register.php");
    }

    $stmt->close();
    $con->close();
} else {
    echo "Invalid access.";
    header("refresh:2; url=register.php");
}
?>
