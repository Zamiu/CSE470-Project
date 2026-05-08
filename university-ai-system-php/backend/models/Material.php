<?php
class Material {
    private $conn;
    private $table_name = "study_materials";

    public $material_id;
    public $course_id;
    public $title;
    public $file_path;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET course_id=:course_id, title=:title, file_path=:file_path";
        $stmt = $this->conn->prepare($query);

        $this->course_id = htmlspecialchars(strip_tags($this->course_id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->file_path = htmlspecialchars(strip_tags($this->file_path));

        $stmt->bindParam(":course_id", $this->course_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":file_path", $this->file_path);

        return $stmt->execute();
    }
}
?>
