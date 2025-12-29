<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-dark: #213448;
            --primary: #547792;
            --primary-light: #94B4C1;
            --accent: #ECEFCA;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary-dark);
            color: #fff;
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--accent);
            font-size: 1.5rem;
            padding: 0 15px;
        }

        .sidebar .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar .nav-list li {
            margin: 0;
            padding: 0;
        }

        .sidebar .nav-list li a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar .nav-list li a:hover {
            background: var(--primary);
            border-left-color: var(--accent);
            padding-left: 25px;
        }

        .sidebar .nav-list li a.active {
            background: var(--primary);
            border-left-color: var(--accent);
            font-weight: 500;
        }

        .sidebar .nav-list li a.logout {
            color: #ff6b6b;
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 15px;
        }

        .sidebar .nav-list li a.logout:hover {
            background: rgba(255, 107, 107, 0.1);
            color: #ff5252;
        }

        /* Content Area */
        .content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
            transition: margin-left 0.3s ease;
        }

        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: var(--primary);
            border: none;
            color: white;
            border-radius: 5px;
            padding: 8px 12px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .content.active-sidebar {
                margin-left: 250px;
            }
        }
    </style>
</head>
<body>
<button class="mobile-menu-btn d-md-none" id="mobileMenuBtn">☰</button>

<div class="sidebar" id="sidebar">
    <h2 class="text-center">Admin Portal</h2>
    <ul class="nav-list">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Overview Metrics</a></li>
        <li><a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">User Management</a></li>
        <li><a href="appointments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : '' ?>">Appointment Management</a></li>
        <li><a href="programs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'programs.php' ? 'active' : '' ?>">Program Management</a></li>
        <li><a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">Analytics & Reporting</a></li>
        <li><a href="announcements.php" class="<?= basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : '' ?>">Communications</a></li>
        <li><a href="settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">Customizations</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>

</div>

<div class="content" id="mainContent">
    <!-- Your page content will go here -->
    
<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    
    mobileMenuBtn.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        mainContent.classList.toggle('active-sidebar');
    });
    
    // Close menu when clicking outside on mobile
    mainContent.addEventListener('click', function() {
        if (window.innerWidth <= 768 && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
            mainContent.classList.remove('active-sidebar');
        }
    });
});
</script>