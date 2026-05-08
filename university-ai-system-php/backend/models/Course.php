<?php
class Course {
    private $conn;
    private $table_name = "courses";

    public $course_id;
    public $faculty_id;
    public $course_code;
    public $course_title;
    public $semester;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT c.course_id, c.course_code, c.course_title, c.semester, u.full_name as faculty_name 
                  FROM " . $this->table_name . " c 
                  LEFT JOIN users u ON c.faculty_id = u.user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readEnrolled($student_id) {
        $query = "SELECT c.course_id, c.course_code, c.course_title, c.semester 
                  FROM enrollments e 
                  JOIN " . $this->table_name . " c ON e.course_id = c.course_id 
                  WHERE e.student_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $student_id);
        $stmt->execute();
        return $stmt;
    }

    public function enroll($student_id, $course_id) {
        $check_query = "SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?";
        $stmt = $this->conn->prepare($check_query);
        $stmt->execute([$student_id, $course_id]);
        if($stmt->rowCount() > 0) return false; // Already enrolled
        
        $query = "INSERT INTO enrollments SET student_id=:student_id, course_id=:course_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":student_id", $student_id);
        $stmt->bindParam(":course_id", $course_id);
        return $stmt->execute();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET faculty_id=:faculty_id, course_code=:course_code, course_title=:course_title, semester=:semester";
        $stmt = $this->conn->prepare($query);

        $this->course_code = htmlspecialchars(strip_tags($this->course_code));
        $this->course_title = htmlspecialchars(strip_tags($this->course_title));
        $this->semester = htmlspecialchars(strip_tags($this->semester));

        $stmt->bindParam(":faculty_id", $this->faculty_id);
        $stmt->bindParam(":course_code", $this->course_code);
        $stmt->bindParam(":course_title", $this->course_title);
        $stmt->bindParam(":semester", $this->semester);

        return $stmt->execute();
    }

    public function readByFaculty($faculty_id) {
        $query = "SELECT course_id, course_code, course_title, semester, created_at FROM " . $this->table_name . " WHERE faculty_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $faculty_id);
        $stmt->execute();
        return $stmt;
    }
}
?>
