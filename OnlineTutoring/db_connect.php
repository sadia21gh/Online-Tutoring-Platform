<?php
// db_connect.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tutoring_db";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
