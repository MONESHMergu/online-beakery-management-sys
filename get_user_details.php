<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'No user ID provided']);
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT id, username, email FROM users WHERE id = $id LIMIT 1");

if ($result && $user = $result->fetch_assoc()) {
    echo json_encode([
        'id' => $user['id'],
        'username' => $user['username'],
        'email' => $user['email']
    ]);
} else {
    echo json_encode(['error' => 'User not found']);
}
?> 