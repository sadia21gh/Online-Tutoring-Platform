<?php
session_start();

// Allow only tutor users
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'tutor') {
    header("Location: index.html"); // redirect to login page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tutor Dashboard</title>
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
            background-color: #ffc107;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #e0a800;
            color: white;
        }
    </style>
</head>
<body>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Tutor)</h2>

    <nav>
        <a href="manage_schedule.php">📅 Manage Your Schedule</a><br>
        <a href="logout.php">Logout</a>
    </nav>

</body>
</html>
