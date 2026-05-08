<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
$name = $_SESSION['full_name'];

$total_users = 0;
if($role == 'admin') {
    require_once '../backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    $q_users = $db->query("SELECT COUNT(*) as count FROM users");
    if($q_users) $total_users = $q_users->fetch()['count'];
}

$faculty_courses = 0;
if($role == 'faculty') {
    require_once '../backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    $q_courses = $db->prepare("SELECT COUNT(*) as count FROM courses WHERE faculty_id = ?");
    $q_courses->execute([$_SESSION['user_id']]);
    if($q_courses) $faculty_courses = $q_courses->fetch()['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AI University System</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <?php if($role == 'student'): ?>
                    <li><a href="student_courses.php">My Courses</a></li>
                    <li><a href="student_assignments.php">Assignments</a></li>
                    <li><a href="student_planner.php">AI Study Planner</a></li>
                <?php elseif($role == 'faculty'): ?>
                    <li><a href="faculty_courses.php">Manage Courses</a></li>
                    <li><a href="faculty_materials.php">Upload Materials</a></li>
                    <li><a href="faculty_assignments.php">Assignments</a></li>
                    <li><a href="faculty_attendance.php">Attendance</a></li>
                    <li><a href="faculty_analytics.php">Analytics</a></li>
                <?php elseif($role == 'admin'): ?>
                    <li><a href="admin_users.php">User Management</a></li>
                    <li><a href="admin_monitoring.php">System Monitoring</a></li>
                <?php endif; ?>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Welcome, <?php echo htmlspecialchars($name); ?> (<?php echo ucfirst($role); ?>)</h2>
            </header>
            
            <div class="dashboard-widgets">
                <?php if($role == 'student'): ?>
                    <div class="widget card">
                        <h3>Upcoming Deadlines</h3>
                        <p>No upcoming assignments.</p>
                    </div>
                    <div class="widget card">
                        <h3>AI Study Progress</h3>
                        <p>Your study plan is on track!</p>
                    </div>
                <?php elseif($role == 'faculty'): ?>
                    <div class="widget card">
                        <h3>Active Courses</h3>
                        <p>You have <?php echo $faculty_courses; ?> active courses.</p>
                    </div>
                    <div class="widget card">
                        <h3>Student Analytics</h3>
                        <p>Average attendance: N/A</p>
                    </div>
                <?php elseif($role == 'admin'): ?>
                    <div class="widget card">
                        <h3>Total Users</h3>
                        <p><?php echo $total_users; ?> Active Users</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
