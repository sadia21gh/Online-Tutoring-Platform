<?php
session_start();

// Allow only student users
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html"); // redirect to login page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }
        h2 {
            color: #333;
        }
        a {
            display: inline-block;
            margin: 10px 0;
            padding: 8px 12px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #1e7e34;
        }
    </style>
</head>
<body>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Student)</h2>

    <nav>
        <a href="book_tutor.php">📚 Book a Tutor</a><br>
        <a href="logout.php">Logout</a>
    </nav>

</body>
</html>
