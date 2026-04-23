<?php
session_start();

// Access control: only admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.html");
    exit();
}

// Include the centralized DB connection
require_once 'db_connect.php';  // Adjust path if needed

$message = "";

// Handle role update with prepared statements for security
if (isset($_POST['update_role'])) {
    $uname = $_POST['username'];
    $new_role = $_POST['role'];

    $stmt = $con->prepare("UPDATE users SET role = ? WHERE username = ?");
    $stmt->bind_param("ss", $new_role, $uname);
    if ($stmt->execute()) {
        $message = "Updated role for $uname to $new_role.";
    } else {
        $message = "Failed to update role.";
    }
    $stmt->close();
}

// Handle delete with prepared statements
if (isset($_GET['delete']) && $_GET['delete'] !== $_SESSION['username']) {
    $del_user = $_GET['delete'];

    $stmt = $con->prepare("DELETE FROM users WHERE username = ?");
    $stmt->bind_param("s", $del_user);

    if ($stmt->execute()) {
        $message = "User $del_user deleted successfully.";
    } else {
        $message = "Failed to delete user.";
    }
    $stmt->close();
}

// Get user list
$sql = "SELECT username, email, role, created_at FROM users ORDER BY created_at DESC";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Users</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 20px; }
        table { border-collapse: collapse; width: 90%; background: white; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #007BFF; color: white; }
        .msg { margin: 15px 0; color: green; }
        select, input[type="submit"] { padding: 5px; }
        a { color: red; text-decoration: none; }
    </style>
</head>
<body>

<h2>Manage Users</h2>
<a href="dashboard_admin.php">← Back to Dashboard</a> |
<a href="logout.php">Logout</a>

<?php if (!empty($message)) echo "<div class='msg'>$message</div>"; ?>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>Username</th><th>Email</th><th>Role</th><th>Created At</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";

        echo "<td>
                <form method='POST'>
                    <input type='hidden' name='username' value='" . htmlspecialchars($row['username']) . "'>
                    <select name='role'>
                        <option value='student'" . ($row['role'] == 'student' ? ' selected' : '') . ">Student</option>
                        <option value='tutor'" . ($row['role'] == 'tutor' ? ' selected' : '') . ">Tutor</option>
                        <option value='admin'" . ($row['role'] == 'admin' ? ' selected' : '') . ">Admin</option>
                    </select>
                    <input type='submit' name='update_role' value='Update'>
                </form>
              </td>";

        echo "<td>" . $row['created_at'] . "</td>";

        echo "<td>";
        if ($row['username'] !== $_SESSION['username']) {
            echo "<a href='?delete=" . urlencode($row['username']) . "' onclick='return confirm(\"Delete user?\")'>Delete</a>";
        } else {
            echo "You";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found.</p>";
}

// Close connection
$con->close();
?>

</body>
</html>
