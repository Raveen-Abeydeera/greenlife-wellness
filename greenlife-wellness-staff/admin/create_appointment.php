<?php
session_start();
include_once '../php/config.php';


if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = (int)$_POST['client_id'];
    $therapist_id = (int)$_POST['therapist_id'];
    $service_id = (int)$_POST['service_id'];
    $date = $_POST['date'];
    $stmt = $conn->prepare("INSERT INTO appointments (client_id, therapist_id, service_id, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $client_id, $therapist_id, $service_id, $date);
    if ($stmt->execute()) {
        header("Location: appointments.php");
        exit;
    } else {
        $error = "Error creating appointment.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Appointment - GreenLife Wellness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="content">
            <h1>Create Appointment</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-control" required>
                        <?php
                        $q = $conn->query("SELECT id, fullname FROM users WHERE role='client'");
                        while ($client = $q->fetch_assoc()): ?>
                            <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['fullname']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Therapist</label>
                    <select name="therapist_id" class="form-control" required>
                        <?php
                        $q = $conn->query("SELECT u.id, u.fullname FROM users u WHERE u.role='therapist'");
                        while ($therapist = $q->fetch_assoc()): ?>
                            <option value="<?= $therapist['id'] ?>"><?= htmlspecialchars($therapist['fullname']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Service</label>
                    <select name="service_id" class="form-control" required>
                        <?php
                        $q = $conn->query("SELECT id, name FROM services");
                        while ($service = $q->fetch_assoc()): ?>
                            <option value="<?= $service['id'] ?>"><?= htmlspecialchars($service['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date & Time</label>
                    <input type="datetime-local" name="date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Create Appointment</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
