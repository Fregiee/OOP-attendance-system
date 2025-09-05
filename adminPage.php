<?php
require_once __DIR__ . '/classes/database.php';

// Create database object
$db = new Database();

$courselist = $db->getCourses()
?>
<!DOCTYPE html>
<html>
<head>
    <title>Courses List</title>
</head>
<body>
    <h1>Welcome Admin</h1>
    <?php if ($courselist): ?>
        <ul>
            <?php foreach ($courselist as $course): ?>
                <li>
                    ID: <?= htmlspecialchars($course['id']) ?> -
                    Course: <?= htmlspecialchars($course['course_title']) ?> -
                    year_level: <?= htmlspecialchars($course['year_level']) ?>
                    <a href="viewAttendance.php?course_id=<?php echo $course['id']; ?>">View Attendance</a>
                    <a href="admin/deleteCourse.php?course_id=<?php echo $course['id']; ?>">Delete</a>
                    <a href="admin/updateCourse.php?course_id=<?php echo $course['id']; ?>">Update</a>
                    
                </li>
            <?php endforeach; ?>
            <a href="admin/addCourse.php">
                <button>Add new Course</button>
            </a>
        </ul>
    <?php else: ?>
        <p>No records found.</p>
        <a href="admin/addCourse.php">
                <button>Add new Course</button>
        </a>
    <?php endif; ?>
</body>
</html>
