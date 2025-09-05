<?php
require_once __DIR__ . '/classes/database.php';

// Create database object
$db = new Database();

?>
<!DOCTYPE html>
<html>
<head>
  
</head>
<body>
   <h1>Register user</h1>

    <form action="handleforms.php" method="POST">
        <p>
            <label for="name">name</label>
            <input type="text" name="name">
        </p>
        <p>
            <label for="email">email</label>
            <input type="text" name="email">
        </p>
        <p>
            <label for="password">password</label>
            <input type="password" name="password"><br>
        </p>
        <p>Choose user type:</p>
        <input type="radio" id="student" name="user_type" value="0" checked>
        <label for="student">Student</label><br>
        <input type="radio" id="admin" name="user_type" value="1">
        <label for="admin">Admin</label><br><br>

        <input type="submit" name="registerUserBtn">
    </form>
    <a href="studentlogin.php"> Student Login</a>
    <a href="adminlogin.php"> Admin Login</a>

    
</body>
</html>