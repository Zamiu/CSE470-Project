<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: login.php");
    exit();
}

require_once '../backend/config/database.php';
require_once '../backend/models/Course.php';

$database = new Database();
$db = $database->getConnection();
$courseModel = new Course($db);

$my_courses = $courseModel->readByFaculty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - AI University System</title>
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
                <li><a href="faculty_courses.php" class="active">Manage Courses</a></li>
                <li><a href="faculty_materials.php">Upload Materials</a></li>
                <li><a href="faculty_attendance.php">Attendance</a></li>
                <li><a href="faculty_analytics.php">Analytics</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Manage Courses</h2>
            </header>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-widgets">
                <div class="widget card">
                    <h3>Create New Course</h3>
                    <form action="../backend/controllers/FacultyController.php" method="POST" style="margin-top: 1rem;">
                        <input type="hidden" name="action" value="create_course">
                        
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">Course Code</label>
                            <input type="text" name="course_code" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">Course Title</label>
                            <input type="text" name="course_title" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">Semester</label>
                            <input type="text" name="semester" placeholder="e.g. Fall 2026" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Create Course</button>
                    </form>
                </div>
                
                <div class="widget card" style="grid-column: span 2;">
                    <h3>My Courses</h3>
                    <?php if($my_courses->rowCount() > 0): ?>
                        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                            <thead>
                                <tr>
                                    <th style="text-align: left; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Code</th>
                                    <th style="text-align: left; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Title</th>
                                    <th style="text-align: left; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $my_courses->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);"><strong><?php echo htmlspecialchars($row['course_code']); ?></strong></td>
                                        <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);"><?php echo htmlspecialchars($row['course_title']); ?></td>
                                        <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);"><?php echo htmlspecialchars($row['semester']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>You haven't created any courses yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
