<?php
session_start();
include_once '../php/config.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, password, role, fullname FROM users WHERE email=? AND role='therapist'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;

    if ($row && password_verify($password, $row['password'])) {
        // Check if therapist has a profile
        $stmt2 = $conn->prepare("SELECT id FROM therapists WHERE user_id = ?");
        $stmt2->bind_param("i", $row['id']);
        $stmt2->execute();
        $profileResult = $stmt2->get_result();
        
        if ($profileResult->num_rows === 0) {
            // Create a default therapist profile if none exists
            $defaultSpecialization = "Wellness Therapy";
            $defaultBio = "Certified wellness therapist at GreenLife Wellness";
            
            $stmt3 = $conn->prepare("INSERT INTO therapists (user_id, specialization, bio) VALUES (?, ?, ?)");
            $stmt3->bind_param("iss", $row['id'], $defaultSpecialization, $defaultBio);
            $stmt3->execute();
        }
        
        $_SESSION['therapist_id'] = (int)$row['id'];
        $_SESSION['role'] = 'therapist';
        $_SESSION['user_id'] = (int)$row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Therapist Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <h3 class="mb-3 text-center">Therapist Login</h3>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
</body>
</html>