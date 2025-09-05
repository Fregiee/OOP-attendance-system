<?php
require_once __DIR__ . '/classes/database.php';

// Create database object
$db = new Database();
$student_id = (int) $_GET['user_id']; // cast for safety
$courselist = $db->getCourses();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Insert Attendance</title>
</head>
<body>
   <h1>Insert Attendance</h1>
    
    <?php if ($courselist): ?>
        <form action="handleforms.php" method="POST">
            <label for="course_id">Choose a course:</label>
            <select name="course_id" id="course_id" required>
                <?php foreach ($courselist as $course): ?>
                    <option value="<?= htmlspecialchars($course['id']) ?>">
                        <?= htmlspecialchars($course['course_title']) ?> 
                        (Year <?= htmlspecialchars($course['year_level']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
            <input type="hidden" name="student_id" value="<?= $student_id ?>">
            <input type="submit" name="insertAttendanceBtn" value="Add Attendance">
        </form>
    <?php else: ?>
        <p>No courses available.</p>
    <?php endif; ?>
</body>
</html>
