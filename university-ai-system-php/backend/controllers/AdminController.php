<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../frontend/login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if($_POST['action'] == 'delete_user') {
        $user_id = $_POST['user_id'];
        
        // Prevent admin from deleting themselves
        if($user_id == $_SESSION['user_id']) {
            $_SESSION['error'] = "You cannot delete your own account.";
        } else if($userModel->delete($user_id)) {
            $_SESSION['success'] = "User successfully deleted.";
        } else {
            $_SESSION['error'] = "Failed to delete user.";
        }
        header("Location: ../../frontend/admin_users.php");
        exit();
    }
}
?>
