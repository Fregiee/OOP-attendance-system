<?php
require_once __DIR__ . '/classes/database.php';

// Create database object
$db = new Database();

$userId = (int) $_GET['user_id']; // cast for safety

$attendances = $db->getAttendancesByUserId($userId);

?>
<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
    <h1>Attendances</h1>
    <?php if ($attendances): ?>
        <ul>
            <?php foreach ($attendances as $attendance): ?>
                <li>
                    Attendance ID: <?= htmlspecialchars($attendance['id']) ?> - 
                    Course: <?= htmlspecialchars($attendance['course_title']) ?> - 
                    Date: <?= htmlspecialchars($attendance['date_added']) ?>
                    Late: <?= htmlspecialchars($attendance['is_late']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
         <a href="addAttendance.php?user_id=<?php echo $userId; ?>">
            <button>Add new attendance</button>
        </a>
    <?php else: ?>
        <p>No attendance records found.</p>
        <a href="addAttendance.php?user_id=<?php echo $userId; ?>">
            <button>Add new attendance</button>
        </a>
    <?php endif; ?>
</body>
</html>
