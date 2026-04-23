<?php
session_start();

// Access control: only allow logged-in students
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.html");
    exit();
}

// Include centralized DB connection
require_once 'db_connect.php';  // This will now work

$student = $_SESSION['username'];
$message = "";

// Handle booking submission
if (isset($_POST['book']) && isset($_POST['tutor_username'])) {
    $tutor_username = $_POST['tutor_username'];

    // Prevent SQL injection by using prepared statements
    $check_stmt = $con->prepare("SELECT * FROM bookings WHERE student_username = ? AND tutor_username = ?");
    $check_stmt->bind_param("ss", $student, $tutor_username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $message = "You already booked this tutor.";
    } else {
        $insert_stmt = $con->prepare("INSERT INTO bookings (student_username, tutor_username) VALUES (?, ?)");
        $insert_stmt->bind_param("ss", $student, $tutor_username);
        if ($insert_stmt->execute()) {
            $message = "Tutor booked successfully!";
        } else {
            $message = "Booking failed. Please try again.";
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}

// Fetch all tutors
$tutors_stmt = $con->prepare("SELECT username, email FROM users WHERE role = 'tutor'");
$tutors_stmt->execute();
$result = $tutors_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book a Tutor</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        .tutor-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 0 5px #ccc;
            width: 350px;
        }
        .button {
            padding: 8px 15px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .message {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Available Tutors</h2>
<a href="dashboard_student.php">← Back to Dashboard</a> | 
<a href="../logout.php">Logout</a>
<br><br>

<?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='tutor-card'>";
        echo "<strong>Name:</strong> " . htmlspecialchars($row['username']) . "<br>";
        echo "<strong>Email:</strong> " . htmlspecialchars($row['email']) . "<br><br>";
        echo "<form method='POST' action=''>";
        echo "<input type='hidden' name='tutor_username' value='" . htmlspecialchars($row['username']) . "'>";
        echo "<input type='submit' name='book' class='button' value='Book Now'>";
        echo "</form>";
        echo "</div>";
    }
} else {
    echo "<p>No tutors available at the moment.</p>";
}

$tutors_stmt->close();
$con->close();
?>

</body>
</html>
