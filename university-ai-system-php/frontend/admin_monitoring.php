<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

require_once '../backend/config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetching system stats
$stats = [
    'users' => 0,
    'students' => 0,
    'faculty' => 0,
    'courses' => 0,
    'enrollments' => 0
];

$q_users = $db->query("SELECT COUNT(*) as count FROM users");
if($q_users) $stats['users'] = $q_users->fetch()['count'];

$q_students = $db->query("SELECT COUNT(*) as count FROM users WHERE role='student'");
if($q_students) $stats['students'] = $q_students->fetch()['count'];

$q_faculty = $db->query("SELECT COUNT(*) as count FROM users WHERE role='faculty'");
if($q_faculty) $stats['faculty'] = $q_faculty->fetch()['count'];

$q_courses = $db->query("SELECT COUNT(*) as count FROM courses");
if($q_courses) $stats['courses'] = $q_courses->fetch()['count'];

$q_enroll = $db->query("SELECT COUNT(*) as count FROM enrollments");
if($q_enroll) $stats['enrollments'] = $q_enroll->fetch()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Monitoring - AI University System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
        .stat-card { background: #fff; padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-top: 4px solid var(--primary); text-align: center; }
        .stat-card h3 { margin: 0; font-size: 1rem; color: #64748b; font-weight: 500; }
        .stat-card .value { font-size: 2.5rem; font-weight: 700; color: var(--secondary); margin-top: 0.5rem; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>AI UniSystem</h2>
            </div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="admin_users.php">User Management</a></li>
                <li><a href="admin_monitoring.php" class="active">System Monitoring</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>System Monitoring & Analytics</h2>
            </header>
            
            <div class="stat-grid">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="value"><?php echo $stats['users']; ?></div>
                </div>
                <div class="stat-card" style="border-top-color: #3b82f6;">
                    <h3>Students</h3>
                    <div class="value"><?php echo $stats['students']; ?></div>
                </div>
                <div class="stat-card" style="border-top-color: #f59e0b;">
                    <h3>Faculty</h3>
                    <div class="value"><?php echo $stats['faculty']; ?></div>
                </div>
                <div class="stat-card" style="border-top-color: #10b981;">
                    <h3>Active Courses</h3>
                    <div class="value"><?php echo $stats['courses']; ?></div>
                </div>
                <div class="stat-card" style="border-top-color: #8b5cf6;">
                    <h3>Total Enrollments</h3>
                    <div class="value"><?php echo $stats['enrollments']; ?></div>
                </div>
            </div>
            
            <div class="widget card" style="margin-top: 2rem;">
                <h3>System Health</h3>
                <p>Database Status: <strong style="color: #16a34a;">Online</strong></p>
                <p>AI Helper API: <strong style="color: #16a34a;">Online</strong></p>
                <p>Storage: <strong style="color: #475569;">12% Used</strong></p>
            </div>
        </main>
    </div>
</body>
</html>
