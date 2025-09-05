<?php
class Database {
    private $pdo;

    public function __construct() {
        require_once __DIR__ . '/../config/config.php';

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }


    //get courses
    public function getCourses(){
         $stmt = $this->pdo->query("SELECT id, course_title, year_level FROM courses");
        return $stmt->fetchAll();
    }

    public function getCourseById($id) {
    $stmt = $this->pdo->prepare("SELECT id, course_title, year_level FROM courses WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(); // single row or false
    }

    //get users
    public function getUsers() {
        $stmt = $this->pdo->query("SELECT id, name, email FROM users");
        return $stmt->fetchAll();
    }
    public function getUserById($id) {
    $stmt = $this->pdo->prepare("SELECT id, name, email FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(); // single row or false
    }
    public function getUserByEmail($email) {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC); // returns row or false
    }

  
    public function getAttendancesByUserId($userId) {
    $sql = "SELECT a.id, a.date_added, c.course_title
            FROM attendance a
            JOIN courses c ON a.course_id = c.id
            WHERE a.student_id = :student_id";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':student_id' => $userId]);
    return $stmt->fetchAll();
    }
    public function getAttendancesByCourseId($course_id) {
    $stmt = $this->pdo->prepare("
        SELECT a.id, a.date_added, a.is_late, u.id AS student_id, u.name, u.email
        FROM attendance a
        JOIN users u ON a.student_id = u.id
        WHERE a.course_id = :course_id
        ORDER BY a.date_added DESC
    ");
    $stmt->execute([':course_id' => $course_id]);
    return $stmt->fetchAll();
    }
  
    public function updateAttendanceLate($id, $isLate) {
        $stmt = $this->pdo->prepare("UPDATE attendance SET is_late = :is_late WHERE id = :id");
        $stmt->bindParam(':is_late', $isLate, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }


    public function addUsers($name, $email) {
        $sql ="INSERT INTO users(name, email) VALUES (:name, :email)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":name" => $name,
            ':email' => $email
        ]);
    }

    public function addCourse($course_title, $year_level) {
        $sql ="INSERT INTO courses(course_title, year_level) VALUES (:course_title, :year_level)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":course_title" => $course_title,
            ':year_level' => $year_level
        ]);
    }
    public function addAttendance($student_id, $course_id) {
        $sql ="INSERT INTO attendance(student_id, course_id) VALUES (:student_id, :course_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":student_id" => $student_id,
            ':course_id' => $course_id
        ]);
    }
    public function deleteUser($id) {
    // Prepare a DELETE statement
    $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
    
    // Bind the id parameter to the value passed to the function
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    // Execute the statement
    return $stmt->execute();
    }

    public function deleteCourse($id) {
    // Prepare a DELETE statement
   $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }
    
    public function updateUser($name, $email, $id) {
    $stmt = $this->pdo->prepare(
        "UPDATE users SET name = :name, email = :email WHERE id = :id"
    );
    return $stmt->execute([
        ':name'  => $name,
        ':email' => $email,
        ':id'    => $id
    ]);
    }
    public function updateCourse($course_title, $year_level, $id) {
    $stmt = $this->pdo->prepare(
        "UPDATE courses SET course_title = :course_title, year_level = :year_level WHERE id = :id"
    );
    return $stmt->execute([
        ':course_title'  => $course_title,
        ':year_level' => $year_level,
        ':id'    => $id
    ]);
    }

    



    public function loginUser($name, $password) {
    $stmt = $this->pdo->prepare(
        "SELECT id, name, password, type FROM users WHERE name = :name LIMIT 1"
    );
    $stmt->execute([':name' => $name]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user; // valid login
    }
    return false; // invalid login
}

    public function registerUser($name, $email, $password, $type) {
    try {
        // Hash password before saving
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into users table
        $sql = "INSERT INTO users (name, email, password, type) 
                VALUES (:name, :email, :password, :type)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'      => $name,
            ':email'     => $email,
            ':password'  => $hashedPassword,
            ':type' => $type
        ]);
    } catch (PDOException $e) {
        // log error in real apps
        return false;
    }
}

}
