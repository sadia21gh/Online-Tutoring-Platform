<?php
session_start();

// Allow only admin users
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html"); // redirect to login page
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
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
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)</h2>

    <nav>
        <a href="manage_users.php">👥 Manage Users</a><br>
        <a href="logout.php">Logout</a>
    </nav>

</body>
</html>
