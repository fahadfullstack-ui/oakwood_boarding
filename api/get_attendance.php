<?php
/**
 * Lab 13: AJAX Endpoint — Returns Child Attendance in JSON for Parent Portal
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$student_id = (int) ($_GET['student_id'] ?? 1);
if ($student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID.']);
    exit;
}

$stmt = $conn->prepare('SELECT attendance_date, status FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC LIMIT 15');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$summary = ['present' => 0, 'absent' => 0, 'leave' => 0];
foreach ($records as $r) {
    if ($r['status'] === 'Present') $summary['present']++;
    elseif ($r['status'] === 'Absent') $summary['absent']++;
    else $summary['leave']++;
}

echo json_encode(['success' => true, 'student_id' => $student_id, 'summary' => $summary, 'records' => $records]);
