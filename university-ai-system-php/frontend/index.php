<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI University System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">AI UniSystem</a>
        <div class="nav-links">
            <a href="login.php" class="btn btn-primary" style="color: white;">Login</a>
            <a href="register.php">Register</a>
        </div>
    </nav>

    <div class="container hero">
        <h1>Welcome to AI-Powered University Management</h1>
        <p>A smart platform combining course management with intelligent study planning and assistance.</p>
        <a href="register.php" class="btn btn-primary">Get Started</a>
    </div>

    <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="card">
            <h3>For Students</h3>
            <p>Access materials, track your progress, and get AI-generated study plans personalized for you.</p>
        </div>
        <div class="card">
            <h3>For Faculty</h3>
            <p>Manage courses efficiently, upload assignments, and monitor student performance with analytics.</p>
        </div>
        <div class="card">
            <h3>AI Study Helper</h3>
            <p>Get summaries of long PDFs, smart explanations of concepts, and deadline reminders.</p>
        </div>
    </div>
</body>
</html>
