<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$plan = null;
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_plan'])) {
    require_once '../ai/planner.php';
    require_once '../backend/config/database.php';
    require_once '../backend/models/Course.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $courseModel = new Course($db);
    $enrolled = $courseModel->readEnrolled($_SESSION['user_id']);
    
    $courses_array = [];
    while($row = $enrolled->fetch(PDO::FETCH_ASSOC)) {
        $courses_array[] = $row;
    }
    
    $plan = generateStudyPlan($_SESSION['user_id'], $courses_array);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Study Planner - AI University System</title>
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
                <li><a href="student_assignments.php">Assignments</a></li>
                <li><a href="student_planner.php" class="active">AI Study Planner</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>AI Study Planner</h2>
            </header>
            
            <div class="dashboard-widgets">
                <div class="widget card" style="grid-column: 1 / -1;">
                    <h3>Generate Personalized Schedule</h3>
                    <p>Click below to use AI to generate a study plan based on your current course load.</p>
                    <form method="POST" action="">
                        <button type="submit" name="generate_plan" class="btn btn-primary" style="margin-top: 1rem;">Generate AI Plan</button>
                    </form>
                    
                    <?php if($plan): ?>
                        <div style="margin-top: 2rem; padding: 1.5rem; background-color: #f1f5f9; border-radius: 0.5rem; white-space: pre-line; border-left: 4px solid var(--primary);">
                            <strong>Your AI Generated Plan:</strong><br><br>
                            <?php echo htmlspecialchars($plan); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
