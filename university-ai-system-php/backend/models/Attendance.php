<?php
class Attendance {
    private $conn;
    private $table_name = "attendance";

    public $course_id;
    public $student_id;
    public $attendance_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function mark() {
        // Check if attendance already marked for this date
        $check_query = "SELECT * FROM " . $this->table_name . " WHERE course_id = ? AND student_id = ? AND attendance_date = ?";
        $stmt = $this->conn->prepare($check_query);
        $stmt->execute([$this->course_id, $this->student_id, $this->attendance_date]);
        
        if($stmt->rowCount() > 0) {
            // Update
            $query = "UPDATE " . $this->table_name . " SET status=:status WHERE course_id=:course_id AND student_id=:student_id AND attendance_date=:attendance_date";
        } else {
            // Insert
            $query = "INSERT INTO " . $this->table_name . " SET course_id=:course_id, student_id=:student_id, attendance_date=:attendance_date, status=:status";
        }
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":course_id", $this->course_id);
        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->bindParam(":attendance_date", $this->attendance_date);
        $stmt->bindParam(":status", $this->status);

        return $stmt->execute();
    }
}
?>
