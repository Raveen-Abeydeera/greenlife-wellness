<?php
session_start();
include_once '../php/config.php';
include_once '../php/log_action.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$success = $error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $specialty = trim($_POST['specialty'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if (empty($fullname) || empty($email) || empty($password)) {
        $error = 'Full name, email, and password are required.';
    } else {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->fetch_assoc()) {
            $error = 'Email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->begin_transaction();
            
            try {
                // Create user
                $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'therapist')");
                $stmt->bind_param("sss", $fullname, $email, $hash);
                $stmt->execute();

                $user_id = $stmt->insert_id;

                // Create therapist profile
                $stmt = $conn->prepare("INSERT INTO therapists (user_id, specialization, bio) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $user_id, $specialty, $bio);
                $stmt->execute();

                $conn->commit();
                logAction('create_therapist', "Created therapist: $email");
                header('Location: users.php?create=success');
                exit;
            } catch (Throwable $e) {
                $conn->rollback();
                $error = 'Error creating therapist: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Therapist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Create Therapist</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Specialty</label>
                <input type="text" name="specialty" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="3"></textarea>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Therapist</button>
                 <a href="users.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

