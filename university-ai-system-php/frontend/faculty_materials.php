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

// Fetch materials to display
$q_materials = $db->prepare("
    SELECT m.title, m.file_path, c.course_code 
    FROM study_materials m 
    JOIN courses c ON m.course_id = c.course_id 
    WHERE c.faculty_id = ?
    ORDER BY m.uploaded_at DESC
");
$q_materials->execute([$_SESSION['user_id']]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Materials - AI University System</title>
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
                <li><a href="faculty_materials.php" class="active">Upload Materials</a></li>
                <li><a href="faculty_attendance.php">Attendance</a></li>
                <li><a href="faculty_analytics.php">Analytics</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Upload Study Materials</h2>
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
                    <h3>New Material Upload</h3>
                    <p style="color: var(--secondary); margin-bottom: 1.5rem;">Select a course and upload files for your students.</p>
                    
                    <form action="../backend/controllers/FacultyController.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_material">
                        
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">Select Course</label>
                            <select name="course_id" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                                <option value="">-- Choose Course --</option>
                                <?php while($course = $my_courses->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?php echo $course['course_id']; ?>">
                                        <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_title']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">Material Title</label>
                            <input type="text" name="title" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display:block; margin-bottom:0.5rem; color:var(--secondary);">File Upload</label>
                            <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx" required style="width:100%; padding:0.75rem; border:1px solid var(--border-color); border-radius:0.375rem; box-sizing: border-box;">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Upload File</button>
                    </form>
                </div>

                <div class="widget card">
                    <h3>Uploaded Materials</h3>
                    <?php if($q_materials->rowCount() > 0): ?>
                        <ul style="list-style: none; padding: 0;">
                            <?php while($mat = $q_materials->fetch(PDO::FETCH_ASSOC)): ?>
                                <li style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                                    <strong><?php echo htmlspecialchars($mat['title']); ?></strong>
                                    <span style="font-size: 0.8rem; background: #e2e8f0; padding: 0.1rem 0.4rem; border-radius: 4px; margin-left: 0.5rem;">
                                        <?php echo htmlspecialchars($mat['course_code']); ?>
                                    </span>
                                    <br>
                                    <a href="../backend/<?php echo htmlspecialchars($mat['file_path']); ?>" target="_blank" style="font-size: 0.9rem; color: var(--primary); text-decoration: none; display: inline-block; margin-top: 0.5rem;">View File</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>No materials uploaded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
