<?php
class Submission {
    private $conn;
    private $table_name = "submissions";

    public $assignment_id;
    public $student_id;
    public $file_path;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET assignment_id=:assignment_id, student_id=:student_id, file_path=:file_path";
        $stmt = $this->conn->prepare($query);

        $this->assignment_id = htmlspecialchars(strip_tags($this->assignment_id));
        $this->student_id = htmlspecialchars(strip_tags($this->student_id));
        $this->file_path = htmlspecialchars(strip_tags($this->file_path));

        $stmt->bindParam(":assignment_id", $this->assignment_id);
        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->bindParam(":file_path", $this->file_path);

        return $stmt->execute();
    }
}
?>
