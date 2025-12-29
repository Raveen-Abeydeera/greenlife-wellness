<?php
session_start();
include_once '../php/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

include 'includes/sidebar.php'; 
?>

<h1>Program Management & Challenges</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Wellness Programs</h5>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addProgramModal">
                    Add New Program
                </button>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Program Name</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Enrollments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = $conn->query("SELECT p.*, COUNT(pe.id) as enrollments 
                                              FROM programs p 
                                              LEFT JOIN program_enrollments pe ON p.id = pe.program_id 
                                              GROUP BY p.id");
                            while ($program = $q->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($program['name']) ?></td>
                                <td><?= $program['duration_weeks'] ?> weeks</td>
                                <td>LKR <?= number_format($program['price'], 2) ?></td>
                                <td><?= $program['enrollments'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info">View</button>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="return confirmDelete()">Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Wellness Challenges</h5>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addChallengeModal">
                    Add New Challenge
                </button>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Challenge Name</th>
                                <th>Reward Points</th>
                                <th>Participants</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = $conn->query("SELECT c.*, COUNT(cp.id) as participants 
                                              FROM challenges c 
                                              LEFT JOIN challenge_participants cp ON c.id = cp.challenge_id 
                                              GROUP BY c.id");
                            while ($challenge = $q->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($challenge['name']) ?></td>
                                <td><?= $challenge['reward_points'] ?></td>
                                <td><?= $challenge['participants'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info">View</button>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="return confirmDelete()">Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addProgramModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addProgramForm">
                    <div class="mb-3">
                        <label class="form-label">Program Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (weeks)</label>
                        <input type="number" class="form-control" name="duration_weeks">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (LKR)</label>
                        <input type="number" step="0.01" class="form-control" name="price">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addProgram()">Add Program</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Challenge Modal -->
<div class="modal fade" id="addChallengeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Challenge</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addChallengeForm">
                    <div class="mb-3">
                        <label class="form-label">Challenge Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reward Points</label>
                        <input type="number" class="form-control" name="reward_points">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addChallenge()">Add Challenge</button>
            </div>
        </div>
    </div>
</div>

<script>
function addProgram() {
    if (validateForm('addProgramForm')) {
        const formData = new FormData(document.getElementById('addProgramForm'));
        
        ajaxRequest('../php/add_program.php', 'POST', formData, function(response) {
            if (response.success) {
                showNotification('Program added successfully', 'success');
                $('#addProgramModal').modal('hide');
                location.reload();
            } else {
                showNotification('Error: ' + response.error, 'danger');
            }
        });
    }
}

function addChallenge() {
    if (validateForm('addChallengeForm')) {
        const formData = new FormData(document.getElementById('addChallengeForm'));
        
        ajaxRequest('../php/add_challenge.php', 'POST', formData, function(response) {
            if (response.success) {
                showNotification('Challenge added successfully', 'success');
                $('#addChallengeModal').modal('hide');
                location.reload();
            } else {
                showNotification('Error: ' + response.error, 'danger');
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>