<?php
session_start();
include_once '../php/config.php';

if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $stmt = $conn->prepare("INSERT INTO challenges (name, description, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $description, $start_date, $end_date);
    if ($stmt->execute()) {
        header("Location: programs.php");
        exit;
    } else {
        $error = "Error creating challenge.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Challenge - GreenLife Wellness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="app-layout">
        <div class="sidebar">
            <h4 class="p-3">Admin Panel</h4>
            <a href="dashboard.php">Overview Metrics</a>
            <a href="users.php">User Management</a>
            <a href="appointments.php">Appointment Management</a>
            <a href="programs.php" class="active">Program Management</a>
            <a href="reports.php">Analytics & Reporting</a>
            <a href="announcements.php">Communication</a>
            <a href="settings.php">Customization</a>
            <a href="logout.php">Logout</a>
        </div>
        <div class="content">
            <h1>Create Challenge</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Challenge Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Create Challenge</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>