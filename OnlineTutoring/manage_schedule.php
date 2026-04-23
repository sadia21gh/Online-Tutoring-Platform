<?php
session_start();

// Access control: only allow logged-in tutors
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'tutor') {
    header("Location: ../index.html"); // redirect to login page
    echo "You must be logged in as a tutor to access this page.";
    exit();
}

$tutor = $_SESSION['username'];

// Include centralized DB connection
require_once 'db_connect.php';  // adjust path if needed

// Fetch all bookings for this tutor
$stmt = $con->prepare("SELECT student_username, booked_at FROM bookings WHERE tutor_username = ? ORDER BY booked_at DESC");
$stmt->bind_param("s", $tutor);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Schedule</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin-top: 20px;
            background: white;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        a {
            text-decoration: none;
            color: #007BFF;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<h2>Your Booked Students</h2>
<a href="dashboard_tutor.php">← Back to Dashboard</a> | 
<a href="logout.php">Logout</a>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>Student Username</th><th>Booked At</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['student_username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['booked_at']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No students have booked you yet.</p>";
}

$stmt->close();
$con->close();
?>

</body>
</html>
