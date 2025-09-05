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
   <h1>Admin Login</h1>

    <form action="handleforms.php" method="POST">
        <p>
            <label for="name">name</label>
            <input type="text" name="name">
        </p>
        <p>
            <label for="password">password</label>
            <input type="text" name="password"><br>
        </p>
        <input type="submit" name="loginUserBtn"><br>
        <a href="studentlogin.php"> Student Login</a>
         <a href="index.php"> Register </a>
    </form>

    
</body>
</html>