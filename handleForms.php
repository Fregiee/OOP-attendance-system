<?php
require_once 'classes/database.php';

$db = new Database();

if (isset($_POST['insertUserBtn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $saveUser = $db->addUsers($name, $email);
    if ($saveUser) {
        header("Location: adminPage.php");
    }
    else {
        echo "Error occured with the query!";
    }
}
if (isset($_POST['insertCourseBtn'])) {
    $course_title = $_POST['course_title'];
    $year_level = $_POST['year_level'];
    $saveCourse = $db->addCourse($course_title, $year_level);
    if ($saveCourse) {
        header("Location: adminPage.php");
    }
    else {
        echo "Error occured with the query!";
    }

}
if (isset($_POST['insertAttendanceBtn'])) {
    $student_id = (int) $_POST['student_id'];
    $course_id  = (int) $_POST['course_id'];

    // Insert into attendance table
    $saveAttendance = $db->addAttendance($student_id, $course_id);

    if ($saveAttendance) {
        // Redirect back to the student’s page with their ID in the URL
        header("Location: studentPage.php?user_id=" . urlencode($student_id));
        exit;
    } else {
        echo "❌ Error occurred with the query!";
    }
}


if (isset($_POST['deleteUserBtn'])) {
    $id = (int)$_POST['id']; // ensure it's an integer
    $deleted = $db->deleteUser($id);

    if ($deleted) {
        header("Location: adminPage.php");
        // optionally redirect: header("Location: delete_user.php");
    } else {
        echo "Error: No user found with ID $id or deletion failed.";
    }
}

if (isset($_POST['deleteCourseBtn'])) {
    $id = (int)$_POST['id']; // ensure it's an integer
    $deleted = $db->deleteCourse($id);

    if ($deleted) {
        header("Location: adminPage.php");
        // optionally redirect: header("Location: delete_user.php");
    } else {
        echo "Error: No user found with ID $id or deletion failed.";
    }
}

if (isset($_POST['updateUserBtn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $id = (int)$_POST['id'];
    $updateUser = $db->updateUser($name, $email, $id);
    if ($updateUser) {
        header("Location: adminPage.php");
    }
    else {
        echo "Error occured with the query!";
    }
}
if (isset($_POST['updateCourseBtn'])) {
    $course_title = $_POST['course_title'];
    $year_level = $_POST['year_level'];
    $id = (int)$_POST['id'];
    $updateUser = $db->updateCourse($course_title, $year_level, $id);
    if ($updateUser) {
        header("Location: adminPage.php");
    }
    else {
        echo "Error occured with the query!";
    }
}
if (isset($_POST['updateLateManyBtn'])) {
    $isLateValues = $_POST['is_late'] ?? []; // array: [attendance_id => value]

    $allUpdated = true;

    foreach ($isLateValues as $attendanceId => $isLate) {
        $attendanceId = (int) $attendanceId;
        $isLate = trim($isLate);

        $updated = $db->updateAttendanceLate($attendanceId, $isLate);
        if (!$updated) {
            $allUpdated = false;
        }
    }

    if ($allUpdated) {
        header("Location: adminPage.php");
        exit;
    } else {
        echo "Warning: Some late statuses may not have been updated.";
    }
}

if (isset($_POST['loginUserBtn'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $user = $db->loginUser($name, $password);

     if ($user) {
            if ($user['type'] == 1) {
                header("Location: adminPage.php");
            } elseif ($user['type'] == 0) {
                 header("Location: studentPage.php?user_id=" . urlencode($user['id']));
            } else {
                header("Location: index.php"); // fallback
            }
            exit;
    } else {
        echo "Invalid credentials!";
    }
}
if (isset($_POST['registerUserBtn'])) {
    $name     = $_POST['name'];
    $password = $_POST['password'];
    $email    = $_POST['email'];
    $type     = $_POST['user_type'];

    // Check if email already exists
    $check = $db->getUserByEmail($email);

    if ($check) {
        echo "⚠️ Email already registered!";
    } else {
        $user = $db->registerUser($name, $email, $password, $type);
        if ($user) {
            if ($type == 1) {
                header("Location: adminlogin.php");
            } elseif ($type == 0) {
                header("Location: studentlogin.php");
            } else {
                header("Location: index.php"); // fallback
            }
            exit;
        } else {
            echo "❌ Error occurred while registering user!";
        }
    }
}


?>