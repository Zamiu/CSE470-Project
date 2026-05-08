<?php
session_start();
require_once '../config/database.php';
require_once '../models/Course.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: ../../frontend/login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if($_POST['action'] == 'create_course') {
        $course->faculty_id = $_SESSION['user_id'];
        $course->course_code = $_POST['course_code'];
        $course->course_title = $_POST['course_title'];
        $course->semester = $_POST['semester'];
        
        if($course->create()) {
            $_SESSION['success'] = "Course successfully created.";
        } else {
            $_SESSION['error'] = "Failed to create course.";
        }
        header("Location: ../../frontend/faculty_courses.php");
        exit();
    }
    
    if($_POST['action'] == 'upload_material') {
        require_once '../models/Material.php';
        $material = new Material($db);
        
        $course_id = $_POST['course_id'];
        $title = $_POST['title'];
        
        // File Upload Logic
        $target_dir = "../uploads/";
        
        // Create directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_name = basename($_FILES["file"]["name"]);
        $file_name = preg_replace("/[^a-zA-Z0-9.-]/", "_", $file_name); // sanitize
        $target_file = $target_dir . time() . "_" . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Validate File Type
        $allowed_types = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
        
        if(!in_array($file_type, $allowed_types)) {
            $_SESSION['error'] = "Sorry, only PDF, DOC, DOCX, PPT & PPTX files are allowed.";
            header("Location: ../../frontend/faculty_materials.php");
            exit();
        }
        
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            $material->course_id = $course_id;
            $material->title = $title;
            $material->file_path = "uploads/" . time() . "_" . $file_name; // Relative path from backend/
            
            if($material->create()) {
                $_SESSION['success'] = "Material uploaded successfully.";
            } else {
                $_SESSION['error'] = "Database error: Failed to save material info.";
            }
        } else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
        }
        
        header("Location: ../../frontend/faculty_materials.php");
        exit();
    }
    
    if($_POST['action'] == 'mark_attendance') {
        require_once '../models/Attendance.php';
        $attendance = new Attendance($db);
        
        $course_id = $_POST['course_id'];
        $date = $_POST['attendance_date'];
        $students = $_POST['status']; // Array of student_id => status ('present' or 'absent')
        
        $success = true;
        foreach($students as $student_id => $status) {
            $attendance->course_id = $course_id;
            $attendance->student_id = $student_id;
            $attendance->attendance_date = $date;
            $attendance->status = $status;
            
            if(!$attendance->mark()) {
                $success = false;
            }
        }
        
        if($success) {
            $_SESSION['success'] = "Attendance marked successfully.";
        } else {
            $_SESSION['error'] = "Some records failed to save.";
        }
        header("Location: ../../frontend/faculty_attendance.php?course_id=" . $course_id);
        exit();
    }
}
?>
