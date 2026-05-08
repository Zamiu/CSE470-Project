<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments - AI University System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>AI UniSystem</h2>
            </div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="student_courses.php">My Courses</a></li>
                <li><a href="student_assignments.php" class="active">Assignments</a></li>
                <li><a href="student_planner.php">AI Study Planner</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>My Assignments</h2>
            </header>
            
            <div class="dashboard-widgets">
                <div class="widget card" style="grid-column: 1 / -1;">
                    <h3>Pending Assignments</h3>
                    <p>You have no pending assignments at the moment. Great job!</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
