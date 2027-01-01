<?php
/**
 * Lab 13: AJAX Endpoint — Returns Mess Menu for Selected Day in JSON
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$day = trim($_GET['day'] ?? date('l'));
$allowed_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

if (!in_array($day, $allowed_days, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid day requested.']);
    exit;
}

$stmt = $conn->prepare('SELECT day, breakfast, lunch, dinner FROM mess_menu WHERE day = ? LIMIT 1');
$stmt->bind_param('s', $day);
$stmt->execute();
$menu = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$menu) {
    echo json_encode(['success' => false, 'message' => 'No menu found for ' . $day]);
    exit;
}

echo json_encode(['success' => true, 'menu' => $menu]);
