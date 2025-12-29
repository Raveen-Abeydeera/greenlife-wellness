<?php
function glw_run_therapist_migrations($conn) {
    $conn->query("CREATE TABLE IF NOT EXISTS therapist_availability (
        id INT AUTO_INCREMENT PRIMARY KEY,
        therapist_user_id INT NOT NULL,
        day_of_week TINYINT NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (therapist_user_id),
        FOREIGN KEY (therapist_user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $conn->query("CREATE TABLE IF NOT EXISTS session_notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        therapist_user_id INT NOT NULL,
        client_user_id INT NOT NULL,
        appointment_id INT NULL,
        notes TEXT NOT NULL, -- Changed from 'note' to 'notes'
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (therapist_user_id),
        INDEX (client_user_id),
        FOREIGN KEY (therapist_user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (client_user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
?>