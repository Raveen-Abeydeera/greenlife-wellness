<?php
// php/storage.php - rewritten to use mysqli from config.php
require_once __DIR__ . '/config.php';

// Define DATA_DIR for JSON file storage
if (!defined('DATA_DIR')) {
    define('DATA_DIR', __DIR__ . '/data');
}

function get_conn() {
    global $conn;
    return ($conn instanceof mysqli) ? $conn : null;
}

function read_json($file) {
    $path = DATA_DIR . '/' . $file;
    if (!file_exists($path)) return [];
    $txt = file_get_contents($path);
    $data = json_decode($txt, true);
    return $data ?? [];
}

function write_json($file, $data) {
    $path = DATA_DIR . '/' . $file;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

// USERS / CLIENT PROFILE
function get_user_by_id($id) {
    $conn = get_conn();
    if ($conn) {
        $stmt = $conn->prepare("SELECT id, fullname, email, phone, address, date_of_birth, gender, health_conditions, updated_at, created_at, role FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc() ?: null;
    } else {
        $users = read_json('users.json');
        foreach ($users as $u) {
            if ((int)($u['id'] ?? $u['user_id'] ?? 0) === (int)$id) return $u;
        }
        return null;
    }
}

function update_user_profile($id, $fields) {
    $conn = get_conn();
    if ($conn) {
        $allowed = ['fullname','email','phone','address','date_of_birth','gender','health_conditions'];
        $sets = []; $vals = []; $types = "";
        foreach ($allowed as $col) {
            if (array_key_exists($col, $fields)) {
                $sets[] = "`$col` = ?";
                $vals[] = $fields[$col];
                $types .= "s";
            }
        }
        if (empty($sets)) return false;
        $vals[] = $id;
        $types .= "i";
        $sql = "UPDATE users SET " . implode(', ', $sets) . ", updated_at = NOW() WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$vals);
        return $stmt->execute();
    } else {
        $users = read_json('users.json');
        foreach ($users as &$u) {
            if ((int)($u['id'] ?? $u['user_id'] ?? 0) === (int)$id) {
                foreach ($fields as $k=>$v) $u[$k] = $v;
                write_json('users.json', $users);
                return true;
            }
        }
        return false;
    }
}

function change_user_password($id, $new_hash) {
    $conn = get_conn();
    if ($conn) {
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_hash, $id);
        return $stmt->execute();
    } else {
        $users = read_json('users.json');
        foreach ($users as &$u) {
            if ((int)($u['id'] ?? $u['user_id'] ?? 0) === (int)$id) {
                $u['password'] = $new_hash;
                write_json('users.json', $users);
                return true;
            }
        }
        return false;
    }
}

// MESSAGES
function get_messages_for_user($user_id) {
    $conn = get_conn();
    if ($conn) {
        $stmt = $conn->prepare("SELECT m.id, m.sender_id, m.receiver_id, m.message, m.is_read, m.created_at, u.fullname AS sender_name FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE m.receiver_id = ? ORDER BY m.created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $msgs = read_json('messages.json');
        return array_values(array_filter($msgs, fn($m) => (int)($m['receiver_id'] ?? 0) === (int)$user_id));
    }
}

function add_message($msg) {
    $conn = get_conn();
    if ($conn) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_read, created_at) VALUES (?, ?, ?, ?, ?)");
        $sender_id = $msg['sender_id'];
        $receiver_id = $msg['receiver_id'];
        $message = $msg['message'];
        $is_read = isset($msg['is_read']) ? (int)$msg['is_read'] : 0;
        $created_at = $msg['created_at'] ?? date('Y-m-d H:i:s');
        $stmt->bind_param("iisis", $sender_id, $receiver_id, $message, $is_read, $created_at);
        return $stmt->execute();
    } else {
        $msgs = read_json('messages.json');
        $new_id = 1;
        if (!empty($msgs)) {
            $last_msg = end($msgs);
            if (isset($last_msg['id'])) {
                $new_id = $last_msg['id'] + 1;
            }
        }
        $msg['id'] = $new_id;
        $msgs[] = $msg;
        write_json('messages.json', $msgs);
        return true;
    }
}

// APPOINTMENTS
function get_appointments_for_user($user_id, $filters = []) {
    $conn = get_conn();
    if ($conn) {
        $sql = "SELECT id, client_id, therapist_id, service_id, date, status, notes, reminder_sent FROM appointments WHERE client_id = ?";
        $types = "i"; $params = [$user_id];
        if (!empty($filters['status'])) { $sql .= " AND status = ?"; $types .= "s"; $params[] = $filters['status']; }
        if (!empty($filters['date_from'])) { $sql .= " AND date >= ?"; $types .= "s"; $params[] = $filters['date_from']." 00:00:00"; }
        if (!empty($filters['date_to'])) { $sql .= " AND date <= ?"; $types .= "s"; $params[] = $filters['date_to']." 23:59:59"; }
        $sql .= " ORDER BY date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $apps = read_json('appointments.json');
        return array_values(array_filter($apps, function($a) use ($user_id,$filters) {
            if ((int)$a['client_id'] !== (int)$user_id) return false;
            if (!empty($filters['status']) && $a['status'] != $filters['status']) return false;
            if (!empty($filters['date_from']) && $a['date'] < $filters['date_from']) return false;
            if (!empty($filters['date_to']) && $a['date'] > $filters['date_to']) return false;
            return true;
        }));
    }
}

function update_appointment($id, $fields) {
    $conn = get_conn();
    if ($conn) {
        $sets = []; $vals = []; $types = "";
        foreach ($fields as $k=>$v) { $sets[] = "`$k` = ?"; $vals[] = $v; $types .= "s"; }
        $vals[] = $id; $types .= "i";
        $sql = "UPDATE appointments SET " . implode(", ", $sets) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$vals);
        return $stmt->execute();
    } else {
        $apps = read_json('appointments.json');
        foreach ($apps as &$a) {
            if ((int)$a['id'] === (int)$id) {
                foreach ($fields as $k=>$v) $a[$k] = $v;
                write_json('appointments.json', $apps);
                return true;
            }
        }
        return false;
    }
}
?>