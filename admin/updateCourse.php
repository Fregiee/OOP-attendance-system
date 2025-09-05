<?php
require_once __DIR__ . '/../classes/database.php';

// Create database object
$db = new Database();

// Get course_id from URL
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Fetch the course directly
$course = $db->getCourseById($course_id);

// If course not found, stop and show error
if (!$course) {
    die("course not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>

    <form action="../handleforms.php" method="POST">
        <p>
            <label for="course_title">course_title</label>
            <input type="text" name="course_title" value =<?= htmlspecialchars($course['course_title']) ?> (ID: <?= $course['id'] ?>)>
        </p>
        <p>
            <label for="year_level">year_level</label>
            <input type="number" name="year_level" value =<?= htmlspecialchars($course['year_level']) ?> (ID: <?= $course['id'] ?>)><br>
        </p>
        <input type="hidden" name="id" value="<?= $course['id'] ?>">
        <input type="submit" name="updateCourseBtn"><br>
    </form>


</body>
</html>
