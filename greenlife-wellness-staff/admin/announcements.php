<?php
session_start();
include_once '../php/config.php';
// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $target_audience = $_POST['target'] ?? 'all';

    if (empty($title) || empty($message)) {
        $error = 'Title and message are required.';
    } else {
        $insert = $conn->prepare("INSERT INTO announcements (title, message, created_at, target_audience) VALUES (?, ?, NOW(), ?)");
        $insert->bind_param('sss', $title, $message, $target_audience);
        if ($insert->execute()) {
            $announcement_id = $conn->insert_id;

            // Create notifications for targeted users
            if ($target_audience === 'all') {
                $notify_sql = "INSERT INTO notifications (user_id, title, message, created_at) SELECT id, ?, ?, NOW() FROM users";
                $stmt = $conn->prepare($notify_sql);
                $stmt->bind_param('ss', $title, $message);
                $stmt->execute();
                $stmt->close();
            } else {
                // map audience to role
                $role_map = [
                    'clients' => 'client',
                    'therapists' => 'therapist',
                    'admins' => 'admin'
                ];
                if (array_key_exists($target_audience, $role_map)) {
                    $role = $role_map[$target_audience];
                    $notify_sql = "INSERT INTO notifications (user_id, title, message, created_at) SELECT id, ?, ?, NOW() FROM users WHERE role = ?";
                    $stmt = $conn->prepare($notify_sql);
                    $stmt->bind_param('sss', $title, $message, $role);
                    $stmt->execute();
                    $stmt->close();
                }
            }

            $success = 'Announcement sent successfully.';
            logAction('send_announcement', "Sent announcement: $title");
        } else {
            $error = 'Error sending announcement: '. $conn->error;
        }
    }
}

include 'includes/sidebar.php'; 
?>

<h1>Announcements</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Send Announcement</h5>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Target Audience</label>
                <select name="target" class="form-select">
                    <option value="all">All Users</option>
                    <option value="clients">Clients Only</option>
                    <option value="therapists">Therapists Only</option>
                    <option value="admins">Admins Only</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Send Announcement</button>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Recent Announcements</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Target</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
                    while ($announcement = $q->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($announcement['title']) ?></td>
                        <td><?= htmlspecialchars(substr($announcement['message'], 0, 100)) ?>...</td>
                        <td><?= ucfirst($announcement['target_audience']) ?></td>
                        <td><?= date('M j, Y', strtotime($announcement['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>