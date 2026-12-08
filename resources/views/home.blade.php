<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
    
    </style>

</head>

    <body>

<div class="loader">

    <div class="spinner"></div>

    <h2>TaskFlow</h2>

</div>

<nav>

<div class="logo">
📋 TaskFlow
</div>

<ul>

    <li><a href="#features">Features</a></li>

    <li><a href="#stats">Statistics</a></li>

    <li><a href="#preview">Preview</a></li>

    <li>
    <a href="{{ route('login') }}">Login</a>
</li>

</ul>

</nav>

<section class="hero">

<div class="left">

<p class="tag">
✔ Built for Students
</p>

<h1>

Manage every assignment,
project and deadline
in one place.

</h1>

<p>

Stay organized and never miss a deadline.
TaskFlow helps students manage assignments,
projects and activities in one place.

</p>

<button
    type="button"
    onclick="window.location.href='{{ route('login') }}'">
    Get Started
</button>

</div>

<div class="right">

<div class="card">

<h2>This Week</h2>

<div class="task">

✔ Programming Project

</div>

<div class="task">

📚 Database Assignment

</div>

<div class="task">

🌐 Web Development

</div>

<div class="task">

📝 ICT Report

</div>

</div>

</div>

</section>

<section id="features" class="features">

    <h2>Features</h2>

    <div class="feature-container">

        <div class="feature-card">
            <h3>📋 Task Management</h3>
            <p>Create, organize and manage your tasks easily.</p>
        </div>

        <div class="feature-card">
            <h3>⏰ Deadline Tracking</h3>
            <p>Never miss an important assignment again.</p>
        </div>

        <div class="feature-card">
            <h3>🔥 Priority Levels</h3>
            <p>Organize tasks into High, Medium and Low priorities.</p>
        </div>

    </div>

</section>

<section id="stats" class="stats">

    <h2>Trusted by Students</h2>

    <div class="stats-container">

        <div class="stat-box">
            <h3>15,000+</h3>
            <p>Students</p>
        </div>

        <div class="stat-box">
            <h3>98%</h3>
            <p>Completed Tasks</p>
        </div>

        <div class="stat-box">
            <h3>500+</h3>
            <p>Projects Managed</p>
        </div>

    </div>

</section>

<section class="how">

    <h2>How It Works</h2>

    <div class="how-container">

        <div class="how-card">
            <div class="circle">1</div>
            <h3>Create an Account</h3>
            <p>Create your account and access your personal dashboard.</p>
        </div>

        <div class="how-card">
            <div class="circle">2</div>
            <h3>Create Tasks</h3>
            <p>Add your school activities, projects, and assignments.</p>
        </div>

        <div class="how-card">
            <div class="circle">3</div>
            <h3>Stay Organized</h3>
            <p>Track deadlines, update progress, and complete your work on time.</p>
        </div>

    </div>

</section>

<section id="preview" class="preview">

    <h2>Dashboard Preview</h2>

    <p class="preview-text">
        A simple and clean dashboard that helps students stay organized.
    </p>

    <div class="dashboard-preview">

        <div class="sidebar">

            <h3>📋 TaskFlow</h3>

            <ul>
                <li>🏠 Dashboard</li>
                <li>✅ My Tasks</li>
                <li>📅 Calendar</li>
                <li>👤 Profile</li>
                <li>🚪 Logout</li>
            </ul>

        </div>

        <div class="dashboard-content">

    <div class="search-bar">
        <input type="text" placeholder="Search tasks...">
    </div>

    <div class="dashboard-cards">

        <div class="dash-card">
            <h3>12</h3>
            <small>Total Tasks</small>
        </div>

        <div class="dash-card">
            <h3>4</h3>
            <p>Pending</p>
        </div>

        <div class="dash-card">
            <h3>8</h3>
            <p>Completed</p>
        </div>

    </div>


            <div class="recent-task">

                <h3>Recent Tasks</h3>

                <div class="task-item">
                    📚 Database Project
                </div>

                <div class="task-item">
                    🌐 Web Development
                </div>

                <div class="task-item">
                    📝 ICT Reflection
                </div>

            </div>

        </div>

    </div>

</section>

<section class="cta">

    <h2>Ready to Get Organized?</h2>

    <p>
        Start managing your assignments, projects,
        and deadlines today with TaskFlow.
    </p>

    <div class="cta-buttons">

        <a href="{{ route('login') }}" class="primary-btn">
            Login
        </a>

        <a href="{{ route('register') }}" class="secondary-btn">
            Register
        </a>

    </div>

</section>

<footer>

    <div class="footer-container">

        <div class="footer-left">

            <h2>📋 TaskFlow</h2>

            <p>
                A modern task management system designed for students to organize
                assignments, projects, and deadlines.
            </p>

        </div>

        <div class="footer-links">

            <h3>Quick Links</h3>

            <a href="#">Home</a>
            <a href="#">Features</a>
            <a href="#">Dashboard</a>
            <a href="#">Contact</a>

        </div>

        <div class="footer-contact">

            <h3>Contact</h3>

            <p>Email: support@taskflow.com</p>

            <p>Phone: +63 912 345 6789</p>

        </div>

    </div>

    <hr>

    <p class="copyright">
        © 2026 TaskFlow. All Rights Reserved.
    </p>

</footer>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
