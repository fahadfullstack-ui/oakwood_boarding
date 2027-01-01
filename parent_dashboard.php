<?php
$page_title = 'Parent Dashboard';
$active_page = 'parent';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_login(['parent']);

$parent_id = (int) $_SESSION['user_id'];
$pstmt = $conn->prepare('SELECT * FROM parents WHERE id = ? LIMIT 1');
$pstmt->bind_param('i', $parent_id);
$pstmt->execute();
$parent = $pstmt->get_result()->fetch_assoc();
$pstmt->close();

// Allow parent to pick their child (all students sharing the same parent email, fallback to linked student_id)
$cstmt = $conn->prepare('SELECT id, name, roll_no, class, hostel_no, room_no FROM students WHERE id = ? OR parent_email = ? ORDER BY id ASC');
$cstmt->bind_param('is', $parent['student_id'], $parent['email']);
$cstmt->execute();
$children = $cstmt->get_result()->fetch_all(MYSQLI_ASSOC);
$cstmt->close();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="fw-bold mb-1">Parent Portal — <?= e($parent['parent_name']) ?></h1>
    <p class="mb-0 text-light text-opacity-75">View your child's attendance, fee status, and boarding updates in real time.</p>
  </div>
</section>

<section class="container py-5">
  <div class="portal-card mb-4">
    <div class="row g-3 align-items-center">
      <div class="col-md-6">
        <label for="parentChildSelect" class="form-label fw-bold mb-1">Select Child</label>
        <select id="parentChildSelect" class="form-select">
          <?php foreach ($children as $child): ?>
            <option value="<?= (int) $child['id'] ?>">
              <?= e($child['name']) ?> — <?= e($child['roll_no']) ?> (Class <?= e($child['class']) ?>, <?= e($child['hostel_no']) ?> / <?= e($child['room_no']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 text-md-end">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
          <i class="bi bi-check-circle me-1"></i>Live Student Records
        </span>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check text-warning me-2"></i>Attendance Record</h5>
        <div id="parentAttendanceResult"></div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-cash-stack text-warning me-2"></i>Due Fees &amp; Challans</h5>
        <div id="parentFeesResult"></div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
