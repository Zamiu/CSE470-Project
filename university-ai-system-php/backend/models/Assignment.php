<?php
class Assignment {
    private $conn;
    private $table_name = "assignments";

    public $assignment_id;
    public $course_id;
    public $title;
    public $description;
    public $deadline;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET course_id=:course_id, title=:title, description=:description, deadline=:deadline";
        $stmt = $this->conn->prepare($query);

        $this->course_id = htmlspecialchars(strip_tags($this->course_id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->deadline = htmlspecialchars(strip_tags($this->deadline));

        $stmt->bindParam(":course_id", $this->course_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":deadline", $this->deadline);

        return $stmt->execute();
    }

    public function readForStudent($student_id) {
        // Get all assignments for courses the student is enrolled in
        // Also check if the student has already submitted
        $query = "
            SELECT a.assignment_id, a.title, a.description, a.deadline, c.course_code, c.course_title,
                   s.submission_id, s.file_path, s.grade, s.feedback
            FROM " . $this->table_name . " a
            JOIN courses c ON a.course_id = c.course_id
            JOIN enrollments e ON c.course_id = e.course_id
            LEFT JOIN submissions s ON a.assignment_id = s.assignment_id AND s.student_id = ?
            WHERE e.student_id = ?
            ORDER BY a.deadline ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $student_id);
        $stmt->bindParam(2, $student_id);
        $stmt->execute();
        
        return $stmt;
    }
}
?>
