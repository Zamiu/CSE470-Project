<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    if($_POST['action'] == 'register') {
        $user->full_name = $_POST['full_name'];
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];
        $user->role = $_POST['role'];
        
        if($user->emailExists()) {
            $_SESSION['error'] = "Email already exists.";
            header("Location: ../../frontend/register.php");
            exit();
        }
        
        if($user->create()) {
            $_SESSION['success'] = "Registration successful. Please login.";
            header("Location: ../../frontend/login.php");
        } else {
            $_SESSION['error'] = "Registration failed.";
            header("Location: ../../frontend/register.php");
        }
        exit();
    }
    
    if($_POST['action'] == 'login') {
        $user->email = $_POST['email'];
        $password = $_POST['password'];
        
        if($user->emailExists() && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->user_id;
            $_SESSION['full_name'] = $user->full_name;
            $_SESSION['role'] = $user->role;
            
            header("Location: ../../frontend/dashboard.php");
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: ../../frontend/login.php");
        }
        exit();
    }
}

if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: ../../frontend/login.php");
    exit();
}
?>
