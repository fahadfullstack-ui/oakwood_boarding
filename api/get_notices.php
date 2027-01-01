<?php
/**
 * Lab 14: REST API — Returns Hostel / Mess / Academic Notices in JSON
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$rows = $conn->query('SELECT id, title, category, message, created_at FROM notices ORDER BY id DESC LIMIT 10')->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'success' => true,
    'count' => count($rows),
    'notices' => $rows,
]);
