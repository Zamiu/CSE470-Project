<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

require_once '../backend/config/database.php';
require_once '../backend/models/Course.php';

$database = new Database();
$db = $database->getConnection();
$courseModel = new Course($db);

$enrolled_courses = $courseModel->readEnrolled($_SESSION['user_id']);
$all_courses = $courseModel->readAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - AI University System</title>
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
                <li><a href="student_courses.php" class="active">My Courses</a></li>
                <li><a href="student_assignments.php">Assignments</a></li>
                <li><a href="student_planner.php">AI Study Planner</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>My Courses</h2>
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
                <div class="widget card" style="grid-column: 1 / -1;">
                    <h3>Currently Enrolled</h3>
                    <?php if($enrolled_courses->rowCount() > 0): ?>
                        <ul>
                        <?php while($row = $enrolled_courses->fetch(PDO::FETCH_ASSOC)): ?>
                            <li style="margin-bottom: 0.5rem;">
                                <strong><?php echo htmlspecialchars($row['course_code']); ?></strong> - 
                                <?php echo htmlspecialchars($row['course_title']); ?> 
                                (<?php echo htmlspecialchars($row['semester']); ?>)
                            </li>
                        <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>You are not enrolled in any courses yet.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <h3 style="margin-top: 2rem;">Available Courses</h3>
            <div class="dashboard-widgets">
                <?php if($all_courses->rowCount() > 0): ?>
                    <?php while($row = $all_courses->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="widget card">
                            <h4><?php echo htmlspecialchars($row['course_title']); ?></h4>
                            <p style="font-size: 0.9rem; color: var(--secondary);">Code: <?php echo htmlspecialchars($row['course_code']); ?></p>
                            <p style="font-size: 0.9rem; color: var(--secondary);">Faculty: <?php echo htmlspecialchars($row['faculty_name']); ?></p>
                            
                            <form action="../backend/controllers/StudentController.php" method="POST" style="margin-top: 1rem;">
                                <input type="hidden" name="action" value="enroll">
                                <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                                <button type="submit" class="btn btn-primary" style="padding: 0.5rem; width: 100%;">Enroll Now</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No courses available right now.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
