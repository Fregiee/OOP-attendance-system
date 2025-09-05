<?php
require_once __DIR__ . '/classes/database.php';
$db = new Database();

$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$attendances = $db->getAttendancesByCourseId($courseId);

if (!$attendances) {
    die("No attendance records found for this course.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Late Statuses</title>
</head>
<body>
    <h1>Edit Late Statuses</h1>

    <form action="handleForms.php" method="POST">
        <input type="hidden" name="course_id" value="<?= $courseId ?>">

        <ul>
        <?php foreach ($attendances as $attendance): ?>
            <li>
                <?= htmlspecialchars($attendance['name']) ?> (<?= htmlspecialchars($attendance['email']) ?>)  
                | Date: <?= htmlspecialchars($attendance['date_added']) ?>
                <br>
                <label>Is Late:</label>
                <input type="text" name="is_late[<?= $attendance['id'] ?>]" 
                       value="<?= htmlspecialchars($attendance['is_late']) ?>">
            </li>
        <?php endforeach; ?>
        </ul>

        <input type="submit" name="updateLateManyBtn" value="Update Late Statuses">
    </form>

    <a href="adminPage.php">Cancel</a>
</body>
</html>
