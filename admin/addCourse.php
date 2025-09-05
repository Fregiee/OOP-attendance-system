<?php
require_once __DIR__ . '/../classes/database.php';

// Create database object
$db = new Database();

?>
<!DOCTYPE html>
<html>
<head>
  
</head>
<body>
   <h1>Insert User</h1>

    <form action="../handleforms.php" method="POST">
        <p>
            <label for="course_title">Course Title</label>
            <input type="text" name="course_title">
        </p>
        <p>
            <label for="year_level">Year level</label>
            <input type="text" name="year_level"><br>
        </p>
        <input type="submit" name="insertCourseBtn"><br>
    </form>

    
</body>
</html>