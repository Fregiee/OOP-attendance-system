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
    <title>Delete course</title>
</head>
<body>
    <h1>Delete course?</h1>

    <p>Are you sure you want to delete course: <?= htmlspecialchars($course['course_title']) ?> (ID: <?= $course['id'] ?>)?</p>

    <form action="../handleForms.php" method="POST">
        <input type="hidden" name="id" value="<?= $course['id'] ?>">
        <input type="submit" name="deleteCourseBtn" value="Yes, Delete course">
    </form>
    <a href="../adminPage.php">Cancel</a>

</body>
</html>
