<?php
session_start();
require_once '../config/database.php';
require_once '../models/Course.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../../frontend/login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if($_POST['action'] == 'enroll') {
        $course_id = $_POST['course_id'];
        $student_id = $_SESSION['user_id'];
        
        if($course->enroll($student_id, $course_id)) {
            $_SESSION['success'] = "Successfully enrolled in the course.";
        } else {
            $_SESSION['error'] = "Failed to enroll or already enrolled.";
        }
        header("Location: ../../frontend/student_courses.php");
        exit();
    }
}
?>
