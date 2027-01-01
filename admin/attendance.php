<?php
$page_title = 'Mark Attendance';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden', 'teacher']);

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int) ($_POST['student_id'] ?? 0);
    $att_date = trim($_POST['attendance_date'] ?? date('Y-m-d'));
    $status = $_POST['status'] ?? 'Present';

    if ($student_id <= 0 || !in_array($status, ['Present', 'Absent', 'Leave'], true)) {
        $error_msg = 'Please select a valid student and attendance status.';
    } else {
        $stmt = $conn->prepare('
            INSERT INTO attendance (student_id, attendance_date, status)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ');
        $stmt->bind_param('iss', $student_id, $att_date, $status);
        $stmt->execute();
        $stmt->close();
        $success_msg = 'Attendance saved for ' . $att_date . ' (' . $status . ').';
    }
}

$students = $conn->query('SELECT id, name, roll_no, class, hostel_no FROM students ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
$recent = $conn->query('
    SELECT a.attendance_date, a.status, s.name, s.roll_no, s.class
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    ORDER BY a.attendance_date DESC, s.id ASC
    LIMIT 20
')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Attendance Register</h1>
    <p class="mb-0">Record daily attendance reflected immediately inside the Parent Portal.</p>
  </div>
</section>

<?php $admin_tab = 'attendance'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <?php if ($success_msg): ?><div class="alert alert-success small"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger small"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Mark Student Attendance</h5>
        <form method="POST" action="attendance.php">
          <div class="mb-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
              <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>"><?= e($s['name']) ?> &mdash; <?= e($s['roll_no']) ?> (<?= e($s['class']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="attendance_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
              <option value="Leave">Leave</option>
            </select>
          </div>
          <button type="submit" class="btn btn-gold w-100">Save Attendance</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Recent Attendance Records</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead>
              <tr><th>Date</th><th>Student</th><th>Roll No</th><th>Class</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($recent as $r): ?>
                <?php $cls = $r['status'] === 'Present' ? 'badge-soft-success' : ($r['status'] === 'Absent' ? 'badge-soft-danger' : 'badge-soft-gold'); ?>
                <tr>
                  <td><?= e($r['attendance_date']) ?></td>
                  <td class="fw-semibold"><?= e($r['name']) ?></td>
                  <td><?= e($r['roll_no']) ?></td>
                  <td><?= e($r['class']) ?></td>
                  <td><span class="badge rounded-pill <?= $cls ?>"><?= e($r['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
