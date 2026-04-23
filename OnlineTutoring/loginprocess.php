<?php
session_start();

if (isset($_POST['submit'])) {
    $uname = $_POST['uname'] ?? '';
    $pass = $_POST['pass'] ?? '';

    // Basic validation
    if (empty($uname) || empty($pass)) {
        echo "Please enter username and password.";
        header("refresh:2; url=index.html");
        exit();
    }

    // Use centralized DB connection
    require_once 'db_connect.php';

    // Use prepared statements
    $stmt = $con->prepare("SELECT username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Use password_verify if passwords are hashed
        if (password_verify($pass, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header("Location: dashboard_admin.php");
                    break;
                case 'student':
                    header("Location: dashboard_student.php");
                    break;
                case 'tutor':
                    header("Location: dashboard_tutor.php");
                    break;
                default:
                    echo "Invalid user role.";
                    session_destroy();
                    exit();
            }
            exit();
        } else {
            echo "Incorrect password.";
            header("refresh:2; url=index.html");
        }
    } else {
        echo "User not found.";
        header("refresh:2; url=index.html");
    }

    $stmt->close();
    $con->close();
} else {
    echo "Please submit the form.";
    header("refresh:2; url=index.html");
}
?>
