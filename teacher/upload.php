<?php
$page_title = 'Upload Homework (Teacher)';
$active_page = 'teacher';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['teacher', 'warden']);

$success_msg = '';
$error_msg = '';

// LAB 12: Teacher PDF Upload (< 2MB, enctype="multipart/form-data")
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $class_name = trim($_POST['class_name'] ?? '');
    $due_date = trim($_POST['due_date'] ?? '');

    if ($title === '' || $subject === '' || empty($_FILES['homework_pdf']['name'])) {
        $error_msg = 'Please complete all fields and choose a PDF file.';
    } else {
        $file = $_FILES['homework_pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $max_bytes = 2 * 1024 * 1024; // 2MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error_msg = 'File upload failed. Please try again.';
        } elseif ($ext !== 'pdf') {
            $error_msg = 'Only PDF files are allowed.';
        } elseif ($file['size'] > $max_bytes) {
            $error_msg = 'File size must be less than 2MB.';
        } else {
            $target_dir = __DIR__ . '/../homework/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $safe_name = 'hw_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
            $target_path = $target_dir . $safe_name;

            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                $rel_path = 'homework/' . $safe_name;
                $uploader = (int) $_SESSION['user_id'];
                $stmt = $conn->prepare('INSERT INTO homework (title, subject, class_name, due_date, file_path, uploaded_by) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('sssssi', $title, $subject, $class_name, $due_date, $rel_path, $uploader);
                $stmt->execute();
                $stmt->close();
                $success_msg = 'Homework "' . $title . '" uploaded successfully as PDF.';
            } else {
                $error_msg = 'Unable to save uploaded file.';
            }
        }
    }
}

$homework_list = $conn->query('SELECT * FROM homework ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);

$submissions_list = $conn->query('
    SELECT sub.id, sub.file_path, sub.remarks, sub.submitted_at,
           st.name AS student_name, st.roll_no, st.class AS student_class,
           hw.title AS homework_title, hw.subject
    FROM submissions sub
    JOIN students st ON sub.student_id = st.id
    JOIN homework hw ON sub.homework_id = hw.id
    ORDER BY sub.submitted_at DESC
')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="fw-bold mb-1">Teacher Homework Upload</h1>
    <p class="mb-0 text-light text-opacity-75">Publish PDF homework assignments and worksheets for your classes.</p>
  </div>
</section>

<?php $admin_tab = 'homework'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <?php if ($success_msg): ?><div class="alert alert-success"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="portal-card">
        <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Upload New Homework</h5>
        <form method="POST" action="upload.php" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label fw-semibold">Assignment Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g., Chapter 4 Worksheet" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-7">
              <label class="form-label fw-semibold">Subject</label>
              <input type="text" name="subject" class="form-control" placeholder="e.g., Mathematics" required>
            </div>
            <div class="col-5">
              <label class="form-label fw-semibold">Class</label>
              <select name="class_name" class="form-select">
                <option value="5th">5th</option><option value="6th">6th</option><option value="7th">7th</option>
                <option value="8th" selected>8th</option><option value="9th">9th</option><option value="10th">10th</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">PDF File (max 2MB)</label>
            <input type="file" name="homework_pdf" class="form-control" accept=".pdf,application/pdf" required>
          </div>
          <button type="submit" class="btn btn-gold w-100 fw-semibold"><i class="bi bi-cloud-upload me-1"></i>Upload Homework PDF</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Uploaded Assignments</h5>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle mb-0 small">
            <thead><tr><th>Title</th><th>Subject</th><th>Class</th><th>Due</th><th>File</th></tr></thead>
            <tbody>
              <?php foreach ($homework_list as $hw): ?>
                <tr>
                  <td class="fw-semibold"><?= e($hw['title']) ?></td>
                  <td><?= e($hw['subject']) ?></td>
                  <td><?= e($hw['class_name']) ?></td>
                  <td><?= e($hw['due_date']) ?></td>
                  <td><a class="btn btn-outline-primary btn-sm py-0 px-2" href="<?= e(base_url($hw['file_path'])) ?>" target="_blank">PDF</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Student Submitted Assignments -->
  <div class="portal-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="fw-bold mb-0"><i class="bi bi-inbox-fill text-warning me-2"></i>Student Submissions</h5>
        <small class="text-muted">All PDF assignments submitted by students appear here automatically.</small>
      </div>
      <span class="badge bg-navy text-warning px-3 py-2" style="background:#0b1f3a;"><?= count($submissions_list) ?> Total</span>
    </div>
    <?php if (empty($submissions_list)): ?>
      <p class="text-muted small mb-0">No student submissions received yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm table-striped table-hover align-middle small mb-0">
          <thead>
            <tr><th>Student</th><th>Roll No</th><th>Class</th><th>Assignment</th><th>Remarks</th><th>Submitted At</th><th>File</th></tr>
          </thead>
          <tbody>
            <?php foreach ($submissions_list as $sub): ?>
              <tr>
                <td class="fw-semibold"><?= e($sub['student_name']) ?></td>
                <td><span class="badge bg-dark"><?= e($sub['roll_no']) ?></span></td>
                <td><?= e($sub['student_class']) ?></td>
                <td><?= e($sub['homework_title']) ?> <small class="text-muted">(<?= e($sub['subject']) ?>)</small></td>
                <td><?= e($sub['remarks'] ?: '—') ?></td>
                <td><?= e($sub['submitted_at']) ?></td>
                <td>
                  <a class="btn btn-outline-danger btn-sm py-0 px-2" href="<?= e(base_url($sub['file_path'])) ?>" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>View PDF
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
