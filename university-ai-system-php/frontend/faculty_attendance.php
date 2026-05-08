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

// Fetch courses for dropdown
$my_courses = $courseModel->readByFaculty($_SESSION['user_id']);

$selected_course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;
$students = null;

if($selected_course_id) {
    $q_students = $db->prepare("
        SELECT u.user_id, u.full_name, u.email 
        FROM enrollments e 
        JOIN users u ON e.student_id = u.user_id 
        WHERE e.course_id = ?
    ");
    $q_students->execute([$selected_course_id]);
    $students = $q_students;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - AI University System</title>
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
                <li><a href="faculty_courses.php">Manage Courses</a></li>
                <li><a href="faculty_materials.php">Upload Materials</a></li>
                <li><a href="faculty_attendance.php" class="active">Attendance</a></li>
                <li><a href="faculty_analytics.php">Analytics</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Track Attendance</h2>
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
                    <h3>Select Course</h3>
                    <form action="faculty_attendance.php" method="GET" style="margin-top: 1rem; display: flex; gap: 1rem;">
                        <select name="course_id" required style="flex: 1; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem;">
                            <option value="">-- Choose Course --</option>
                            <?php while($course = $my_courses->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $course['course_id']; ?>" <?php echo ($selected_course_id == $course['course_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_title']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Load Students</button>
                    </form>
                </div>
                
                <?php if($selected_course_id && $students): ?>
                <div class="widget card" style="grid-column: span 2;">
                    <h3>Mark Attendance</h3>
                    <?php if($students->rowCount() > 0): ?>
                        <form action="../backend/controllers/FacultyController.php" method="POST">
                            <input type="hidden" name="action" value="mark_attendance">
                            <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($selected_course_id); ?>">
                            
                            <div style="margin-bottom: 1.5rem;">
                                <label style="display:block; margin-bottom:0.5rem; font-weight: 500;">Date:</label>
                                <input type="date" name="attendance_date" required value="<?php echo date('Y-m-d'); ?>" style="padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem;">
                            </div>
                            
                            <table style="width: 100%; border-collapse: collapse; margin-top: 1rem; margin-bottom: 1.5rem;">
                                <thead>
                                    <tr>
                                        <th style="text-align: left; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Student Name</th>
                                        <th style="text-align: center; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Present</th>
                                        <th style="text-align: center; padding: 0.75rem; border-bottom: 1px solid var(--border-color);">Absent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $students->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color);">
                                                <strong><?php echo htmlspecialchars($row['full_name']); ?></strong><br>
                                                <span style="font-size: 0.8rem; color: var(--secondary);"><?php echo htmlspecialchars($row['email']); ?></span>
                                            </td>
                                            <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color); text-align: center;">
                                                <input type="radio" name="status[<?php echo $row['user_id']; ?>]" value="present" required>
                                            </td>
                                            <td style="padding: 0.75rem; border-bottom: 1px solid var(--border-color); text-align: center;">
                                                <input type="radio" name="status[<?php echo $row['user_id']; ?>]" value="absent" required>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Attendance</button>
                        </form>
                    <?php else: ?>
                        <p>No students enrolled in this course yet.</p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
