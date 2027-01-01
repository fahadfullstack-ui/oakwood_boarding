<?php
/**
 * Lab 14: REST API — Returns Due Fees & Challans for a Student in JSON
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$student_id = (int) ($_GET['student_id'] ?? 1);
if ($student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID.']);
    exit;
}

$stmt = $conn->prepare('SELECT id, month, amount, due_date, status FROM fees WHERE student_id = ? ORDER BY due_date DESC');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$fees = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_due = 0.0;
foreach ($fees as $f) {
    if ($f['status'] !== 'Paid') {
        $total_due += (float) $f['amount'];
    }
}

echo json_encode([
    'success' => true,
    'student_id' => $student_id,
    'total_due' => $total_due,
    'fees' => $fees,
]);
