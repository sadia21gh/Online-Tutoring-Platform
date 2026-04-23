<?php
// Session check
if (session_status() >= 0){
    session_start();
    if (isset($_SESSION["uname"])) {
        header("refresh: 0.5; url = private.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Tutoring App</title>
</head>
<body>
    <h2>Registration</h2>
    <form action="process.php" method="post">

        Email <input type="text" name="uname"><br>   
        Password <input type="password" name="pass"><br>  
        Confirm Password <input type="password" name="cpass"><br>
        Role:
        <select name="role">
            <option value="student">Student</option>
            <option value="tutor">Tutor</option>
            <option value="admin">Admin</option>
        </select><br>

        <input type="submit" name="submit" value="Register"><br>

    </form>
    <a href="index.html">Back to Login</a>
</body>
</html>
