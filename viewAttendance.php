<?php
require_once __DIR__ . '/classes/database.php';

// Create database object
$db = new Database();

// Get course_id from URL
$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

// Fetch all attendances for this course
$attendances = $db->getAttendancesByCourseId($courseId);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Course Attendance</title>
</head>
<body>
    <h1>Attendance Records</h1>

    <?php if ($attendances): ?>
        <ul>
            <?php foreach ($attendances as $attendance): ?>
                <li>
                    Student: <?= htmlspecialchars($attendance['name']) ?> (<?= htmlspecialchars($attendance['email']) ?>)  
                    | Date: <?= htmlspecialchars($attendance['date_added']) ?> | Late: <?= htmlspecialchars($attendance['is_late']) ?>
                    

                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No attendance records found for this course.</p>
    <?php endif; ?>
    <a href="editLate.php?course_id=<?= $courseId ?>">Edit Lates</a> <br>
    <a href="adminPage.php">Back</a>
</body>
</html>
