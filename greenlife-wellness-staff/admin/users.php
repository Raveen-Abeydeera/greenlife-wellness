<?php
session_start();
include_once '../php/config.php';


// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

// Ensure CSRF token is set for delete operations
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


include 'includes/sidebar.php'; 
?>

<h1>User Management</h1>

<?php if (isset($_GET['update']) && $_GET['update'] == 'success'): ?>
    <div class="alert alert-success">User updated successfully!</div>
<?php elseif (isset($_GET['update']) && $_GET['update'] == 'error'): ?>
    <div class="alert alert-danger">Failed to update user.</div>
<?php endif; ?>


<ul class="nav nav-tabs" id="userTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="clients-tab" data-bs-toggle="tab" data-bs-target="#clients" type="button" role="tab" aria-controls="clients" aria-selected="true">Clients</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="therapists-tab" data-bs-toggle="tab" data-bs-target="#therapists" type="button" role="tab" aria-controls="therapists" aria-selected="false">Therapists</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="admins-tab" data-bs-toggle="tab" data-bs-target="#admins" type="button" role="tab" aria-controls="admins" aria-selected="false">Admins</button>
    </li>
</ul>

<div class="tab-content" id="userTabsContent">
    <!-- Clients Tab -->
    <div class="tab-pane fade show active" id="clients" role="tabpanel" aria-labelledby="clients-tab">
        <div class="mt-3">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Appointments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $conn->query("SELECT u.*, COUNT(a.id) as appointment_count
                        FROM users u
                        LEFT JOIN appointments a ON u.id = a.client_id
                        WHERE u.role = 'client'
                        GROUP BY u.id");
                    while ($user = $q->fetch_assoc()):
                    ?>
                    <tr id="user-row-<?= $user['id'] ?>">
                        <td><?= htmlspecialchars($user['fullname']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['phone'] ?? 'N/A') ?></td>
                        <td><?= $user['appointment_count'] ?></td>
                        <td>
                            <a href="view_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-info">View</a>
                            <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button class="btn btn-sm btn-danger delete-user-btn" data-id="<?= $user['id'] ?>">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Therapists Tab -->
    <div class="tab-pane fade" id="therapists" role="tabpanel" aria-labelledby="therapists-tab">
        <div class="mt-3">
            <a href="create_therapist.php" class="btn btn-primary mb-3">Add New Therapist</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Specialty</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $conn->query("SELECT u.*, t.specialization
                        FROM users u
                        LEFT JOIN therapists t ON u.id = t.user_id
                        WHERE u.role = 'therapist'");
                    while ($therapist = $q->fetch_assoc()):
                    ?>
                     <tr id="user-row-<?= $therapist['id'] ?>">
                        <td><?= htmlspecialchars($therapist['fullname']) ?></td>
                        <td><?= htmlspecialchars($therapist['email']) ?></td>
                        <td><?= htmlspecialchars($therapist['specialization'] ?? 'N/A') ?></td>
                        <td>
                            <a href="view_user.php?id=<?= $therapist['id'] ?>" class="btn btn-sm btn-info">View</a>
                            <a href="edit_user.php?id=<?= $therapist['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button class="btn btn-sm btn-danger delete-user-btn" data-id="<?= $therapist['id'] ?>">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Admins Tab -->
    <div class="tab-pane fade" id="admins" role="tabpanel" aria-labelledby="admins-tab">
        <div class="mt-3">
            <a href="create_admin.php" class="btn btn-primary mb-3">Add New Admin</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $conn->query("SELECT * FROM users WHERE role = 'admin'");
                    while ($admin = $q->fetch_assoc()):
                    ?>
                    <tr id="user-row-<?= $admin['id'] ?>">
                        <td><?= htmlspecialchars($admin['fullname']) ?></td>
                        <td><?= htmlspecialchars($admin['email']) ?></td>
                        <td>
                           <a href="view_user.php?id=<?= $admin['id'] ?>" class="btn btn-sm btn-info">View</a>
                           <a href="edit_user.php?id=<?= $admin['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                           <?php if ($admin['id'] != $_SESSION['admin_id']): // Prevent admin from deleting themselves ?>
                           <button class="btn btn-sm btn-danger delete-user-btn" data-id="<?= $admin['id'] ?>">Delete</button>
                           <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-user-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-id');
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                const formData = new FormData();
                formData.append('id', userId);
                formData.append('csrf_token', '<?= $_SESSION['csrf_token'] ?>');

                fetch('../php/delete_user.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = document.getElementById('user-row-' + userId);
                        if (row) {
                            row.remove();
                        }
                        alert('User deleted successfully.');
                    } else {
                        alert('Error deleting user: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while trying to delete the user.');
                });
            }
        });
    });
});
</script>


<?php include 'includes/footer.php'; ?>

