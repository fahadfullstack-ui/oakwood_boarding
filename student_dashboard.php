<?php
$page_title = 'Student Dashboard';
$active_page = 'student';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_login(['student']);

$student_id = (int) $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

$fstmt = $conn->prepare('SELECT * FROM fees WHERE student_id = ? ORDER BY due_date DESC');
$fstmt->bind_param('i', $student_id);
$fstmt->execute();
$fees = $fstmt->get_result()->fetch_all(MYSQLI_ASSOC);
$fstmt->close();

$hw_count = (int) $conn->query('SELECT COUNT(*) AS c FROM homework')->fetch_assoc()['c'];
$sub_stmt = $conn->prepare('SELECT COUNT(*) AS c FROM submissions WHERE student_id = ?');
$sub_stmt->bind_param('i', $student_id);
$sub_stmt->execute();
$sub_count = (int) $sub_stmt->get_result()->fetch_assoc()['c'];
$sub_stmt->close();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h1 class="fw-bold mb-1">Welcome, <?= e($student['name']) ?></h1>
      <p class="mb-0 text-light text-opacity-75">Roll No: <strong><?= e($student['roll_no']) ?></strong> &bull; Class: <?= e($student['class']) ?> &bull; <?= e($student['hostel_no']) ?> (<?= e($student['room_no']) ?>)</p>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= e(base_url('student/list.php')) ?>" class="btn btn-gold fw-semibold"><i class="bi bi-journal-arrow-down me-1"></i>Homework List</a>
      <a href="<?= e(base_url('student/submit.php')) ?>" class="btn btn-outline-light"><i class="bi bi-upload me-1"></i>Submit PDF</a>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card">
        <small class="text-muted text-uppercase fw-semibold">Hostel &amp; Room</small>
        <div class="fs-4 fw-bold mt-1" style="color:#0b1f3a;"><?= e($student['room_no'] ?: 'Pending') ?></div>
        <small class="text-muted"><?= e($student['hostel_no']) ?></small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card gold-border">
        <small class="text-muted text-uppercase fw-semibold">Assigned Homework</small>
        <div class="stat-value mt-1"><?= $hw_count ?></div>
        <small class="text-muted">Available PDFs</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <small class="text-muted text-uppercase fw-semibold">My Submissions</small>
        <div class="stat-value mt-1"><?= $sub_count ?></div>
        <small class="text-muted">Uploaded PDFs</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card gold-border">
        <small class="text-muted text-uppercase fw-semibold">Current Class</small>
        <div class="stat-value mt-1"><?= e($student['class']) ?></div>
        <small class="text-muted">Session 2026</small>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-warning me-2"></i>Daily Timetable</h5>
        <table class="table table-sm table-striped mb-0 small">
          <thead><tr><th>Time</th><th>Period / Activity</th></tr></thead>
          <tbody>
            <tr><td>08:00 AM</td><td>Mathematics</td></tr>
            <tr><td>09:00 AM</td><td>Computer Science</td></tr>
            <tr><td>10:00 AM</td><td>English Literature</td></tr>
            <tr><td>11:30 AM</td><td>Physics / General Science</td></tr>
            <tr><td>06:00 PM</td><td>Sports &amp; Physical Training</td></tr>
            <tr><td>07:30 PM</td><td>Evening Supervised Prep</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-receipt text-warning me-2"></i>My Fee Status</h5>
        <table class="table table-sm table-striped align-middle mb-0 small">
          <thead><tr><th>Month</th><th>Amount</th><th>Due Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($fees as $f): ?>
              <?php $cls = $f['status'] === 'Paid' ? 'bg-success' : ($f['status'] === 'Overdue' ? 'bg-danger' : 'bg-warning text-dark'); ?>
              <tr>
                <td><?= e($f['month']) ?></td>
                <td>Rs. <?= number_format((float) $f['amount']) ?></td>
                <td><?= e($f['due_date']) ?></td>
                <td><span class="badge <?= $cls ?>"><?= e($f['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
