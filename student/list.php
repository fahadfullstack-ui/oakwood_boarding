<?php
$page_title = 'Homework List';
$active_page = 'student';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['student', 'teacher', 'warden']);

$homework_list = $conn->query('SELECT * FROM homework ORDER BY due_date ASC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h1 class="fw-bold mb-1">Assigned Homework</h1>
      <p class="mb-0 text-light text-opacity-75">Download PDF worksheets and submit your completed work online.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= e(base_url('student/submit.php')) ?>" class="btn btn-gold fw-semibold"><i class="bi bi-upload me-1"></i>Submit Homework</a>
      <?php if (($_SESSION['role'] ?? '') === 'student'): ?>
        <a href="<?= e(base_url('student_dashboard.php')) ?>" class="btn btn-outline-light btn-sm">Dashboard</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
    <table class="table table-striped table-hover table-oakwood align-middle mb-0">
      <thead>
        <tr><th>ID</th><th>Title</th><th>Subject</th><th>Class</th><th>Due Date</th><th>Download</th></tr>
      </thead>
      <tbody>
        <?php foreach ($homework_list as $hw): ?>
          <tr>
            <td>#<?= (int) $hw['id'] ?></td>
            <td class="fw-semibold"><?= e($hw['title']) ?></td>
            <td><?= e($hw['subject']) ?></td>
            <td><span class="badge bg-secondary"><?= e($hw['class_name']) ?></span></td>
            <td><?= e($hw['due_date']) ?></td>
            <td>
              <a href="<?= e(base_url($hw['file_path'])) ?>" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
