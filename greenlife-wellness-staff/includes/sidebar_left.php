<?php 
// Sidebar for Admin & Therapist 
$isAdmin = strpos($_SERVER['PHP_SELF'], 'admin') !== false;
$isTherapist = strpos($_SERVER['PHP_SELF'], 'therapist') !== false;
?>
<link rel="stylesheet" href="/greenlife-wellness/greenlife-wellness-staff/assets/sidebar_left.css">
<div class="sidebar">
    <h2>GreenLife Wellness</h2>
    <ul>
        <?php if ($isAdmin): ?>
            <li><a href="dashboard.php">Overview Metrics</a></li>
            <li><a href="users.php">User Management</a></li>
            <li><a href="appointments.php">Appointment Management</a></li>
            <li><a href="programs.php">Program Management</a></li>
            <li><a href="reports.php">Analytics & Reporting</a></li>
            <li><a href="announcements.php">Communications</a></li>
            <li><a href="settings.php">Customizations</a></li>
        <?php elseif ($isTherapist): ?>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="schedule.php">Schedule Management</a></li>
            <li><a href="clients.php">Client Management</a></li>
            <li><a href="performance.php">Performance Metrics</a></li>
            <li><a href="programs.php">Program Involvement</a></li>
            <li><a href="messages.php">Messaging</a></li>
        <?php endif; ?>
    </ul>
</div>