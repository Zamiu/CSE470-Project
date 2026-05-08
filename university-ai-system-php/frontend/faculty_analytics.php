<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'faculty') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - AI University System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li><a href="faculty_courses.php">Manage Courses</a></li>
                <li><a href="faculty_materials.php">Upload Materials</a></li>
                <li><a href="faculty_attendance.php">Attendance</a></li>
                <li><a href="faculty_analytics.php" class="active">Analytics</a></li>
                <li><a href="../backend/controllers/AuthController.php?action=logout" class="text-danger">Logout</a></li>
            </ul>
        </aside>
        
        <main class="main-content">
            <header class="topbar">
                <h2>Course Analytics</h2>
            </header>
            
            <div class="stat-grid">
                <div class="stat-card">
                    <h3>Total Enrolled Students</h3>
                    <div class="value">0</div>
                </div>
                <div class="stat-card" style="border-top-color: #f59e0b;">
                    <h3>Average Attendance</h3>
                    <div class="value">0%</div>
                </div>
                <div class="stat-card" style="border-top-color: #10b981;">
                    <h3>Assignments Submitted</h3>
                    <div class="value">0</div>
                </div>
            </div>

            <div class="widget card" style="margin-top: 2rem;">
                <h3>Performance Chart</h3>
                <div style="height: 300px; padding: 1rem;">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const performanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Course 1', 'Course 2', 'Course 3', 'Course 4'],
                datasets: [{
                    label: 'Average Attendance %',
                    data: [85, 92, 78, 90], // Dummy data for visual representation
                    backgroundColor: 'rgba(37, 99, 235, 0.5)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    </script>
</body>
</html>
