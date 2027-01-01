<?php
$page_title = 'Warden Admin Panel';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$total_students = (int) $conn->query('SELECT COUNT(*) AS c FROM students')->fetch_assoc()['c'];
$total_rooms = (int) $conn->query('SELECT COUNT(*) AS c FROM rooms')->fetch_assoc()['c'];
$full_rooms = (int) $conn->query('SELECT COUNT(*) AS c FROM rooms WHERE occupied >= capacity')->fetch_assoc()['c'];
$total_submissions = (int) $conn->query('SELECT COUNT(*) AS c FROM submissions')->fetch_assoc()['c'];
$due_fees = (float) ($conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM fees WHERE status IN ('Due','Overdue')")->fetch_assoc()['s'] ?? 0);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Warden Administration</h1>
    <p class="mb-0">Manage hostels, room allocations, attendance, notices, and student submissions.</p>
  </div>
</section>

<?php $admin_tab = 'overview'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="stat-card">
        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size:0.72rem;letter-spacing:0.04em;">Total Students</small>
        <div class="stat-value mt-1"><?= $total_students ?></div>
        <small class="text-muted">Enrolled Boarders</small>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="stat-card gold-border">
        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size:0.72rem;letter-spacing:0.04em;">Total Rooms</small>
        <div class="stat-value mt-1"><?= $total_rooms ?></div>
        <small class="text-muted"><?= $full_rooms ?> full capacity</small>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="stat-card">
        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size:0.72rem;letter-spacing:0.04em;">Submissions</small>
        <div class="stat-value mt-1"><?= $total_submissions ?></div>
        <small class="text-muted">Homework PDFs</small>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="stat-card gold-border">
        <small class="text-muted text-uppercase fw-semibold d-block" style="font-size:0.72rem;letter-spacing:0.04em;">Pending Fees</small>
        <div class="stat-value currency mt-1 text-danger">Rs. <?= number_format($due_fees) ?></div>
        <small class="text-muted">Due / Overdue</small>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-door-open"></i></div>
        <h5 class="fw-bold mb-2">Rooms &amp; Allocation</h5>
        <p class="small text-muted mb-4 flex-grow-1">Create hostel rooms and assign students with automatic capacity checks when rooms are full.</p>
        <a href="<?= e(base_url('admin/rooms.php')) ?>" class="btn btn-navy btn-sm align-self-start px-3">Open Room Manager</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-people"></i></div>
        <h5 class="fw-bold mb-2">Student Directory</h5>
        <p class="small text-muted mb-4 flex-grow-1">Browse all registered boarders with roll numbers, classes, hostel wings, and parent contacts.</p>
        <a href="<?= e(base_url('admin/view_students.php')) ?>" class="btn btn-navy btn-sm align-self-start px-3">View Directory</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-pencil-square"></i></div>
        <h5 class="fw-bold mb-2">Update / Remove Student</h5>
        <p class="small text-muted mb-4 flex-grow-1">Reallocate a student to a different hostel room or remove an inactive student record.</p>
        <a href="<?= e(base_url('admin/update_delete.php')) ?>" class="btn btn-navy btn-sm align-self-start px-3">Manage Records</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-megaphone"></i></div>
        <h5 class="fw-bold mb-2">Campus Notices</h5>
        <p class="small text-muted mb-4 flex-grow-1">Publish and manage official announcements shown live on the public home page.</p>
        <a href="<?= e(base_url('admin/notices.php')) ?>" class="btn btn-navy btn-sm align-self-start px-3">Manage Notices</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-calendar-check"></i></div>
        <h5 class="fw-bold mb-2">Attendance Register</h5>
        <p class="small text-muted mb-4 flex-grow-1">Mark daily attendance updated immediately inside the Parent Portal dashboard.</p>
        <a href="<?= e(base_url('admin/attendance.php')) ?>" class="btn btn-navy btn-sm align-self-start px-3">Open Register</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-inbox"></i></div>
        <h5 class="fw-bold mb-2">Homework &amp; Submissions</h5>
        <p class="small text-muted mb-4 flex-grow-1">Inspect published teacher assignments and download student-submitted PDF homework.</p>
        <a href="<?= e(base_url('teacher/upload.php')) ?>" class="btn btn-gold btn-sm align-self-start px-3">View Submissions</a>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
