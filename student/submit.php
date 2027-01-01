<?php
$page_title = 'Submit Homework';
$active_page = 'student';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['student']);

$student_id = (int) $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// LAB 12: Student PDF Homework Submission (PDF only, < 2MB -> /homework_submissions/)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $homework_id = (int) ($_POST['homework_id'] ?? 0);
    $remarks = trim($_POST['remarks'] ?? '');

    if ($homework_id <= 0 || empty($_FILES['submission_pdf']['name'])) {
        $error_msg = 'Please select an assignment and attach a PDF file.';
    } else {
        $file = $_FILES['submission_pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $max_bytes = 2 * 1024 * 1024;

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error_msg = 'Upload error occurred.';
        } elseif ($ext !== 'pdf') {
            $error_msg = 'Invalid file type. Only PDF submissions are allowed.';
        } elseif ($file['size'] > $max_bytes) {
            $error_msg = 'Submission PDF must be smaller than 2MB.';
        } else {
            $target_dir = __DIR__ . '/../homework_submissions/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $safe_name = 'sub_s' . $student_id . '_h' . $homework_id . '_' . time() . '.pdf';
            if (move_uploaded_file($file['tmp_name'], $target_dir . $safe_name)) {
                $rel_path = 'homework_submissions/' . $safe_name;
                $stmt = $conn->prepare('INSERT INTO submissions (homework_id, student_id, file_path, remarks) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('iiss', $homework_id, $student_id, $rel_path, $remarks);
                $stmt->execute();
                $stmt->close();
                $success_msg = 'Your homework PDF was submitted successfully!';
            } else {
                $error_msg = 'Could not store uploaded PDF.';
            }
        }
    }
}

$homework_list = $conn->query('SELECT id, title, subject, due_date FROM homework ORDER BY due_date ASC')->fetch_all(MYSQLI_ASSOC);

$sstmt = $conn->prepare('
    SELECT s.*, h.title AS homework_title
    FROM submissions s
    JOIN homework h ON s.homework_id = h.id
    WHERE s.student_id = ?
    ORDER BY s.submitted_at DESC
');
$sstmt->bind_param('i', $student_id);
$sstmt->execute();
$my_subs = $sstmt->get_result()->fetch_all(MYSQLI_ASSOC);
$sstmt->close();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h1 class="fw-bold mb-1">Submit Homework (PDF Only)</h1>
      <p class="mb-0 text-light text-opacity-75">Upload your completed assignment as a PDF document (maximum file size: 2MB).</p>
    </div>
    <a href="<?= e(base_url('student_dashboard.php')) ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
  </div>
</section>

<section class="container py-5">
  <?php if ($success_msg): ?><div class="alert alert-success"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Upload Your Solution</h5>
        <form method="POST" action="submit.php" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Homework</label>
            <select name="homework_id" class="form-select" required>
              <?php foreach ($homework_list as $hw): ?>
                <option value="<?= (int) $hw['id'] ?>">#<?= (int) $hw['id'] ?> — <?= e($hw['title']) ?> (Due: <?= e($hw['due_date']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Attach PDF (max 2MB)</label>
            <input type="file" name="submission_pdf" class="form-control" accept=".pdf,application/pdf" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Remarks (Optional)</label>
            <input type="text" name="remarks" class="form-control" placeholder="Short note for teacher...">
          </div>
          <button type="submit" class="btn btn-gold w-100 fw-semibold"><i class="bi bi-upload me-1"></i>Submit PDF</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">My Submission History</h5>
        <?php if (empty($my_subs)): ?>
          <p class="text-muted small mb-0">You have not submitted any homework yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle small mb-0">
              <thead><tr><th>Homework</th><th>Submitted At</th><th>Remarks</th><th>File</th></tr></thead>
              <tbody>
                <?php foreach ($my_subs as $sub): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($sub['homework_title']) ?></td>
                    <td><?= e($sub['submitted_at']) ?></td>
                    <td><?= e($sub['remarks']) ?></td>
                    <td><a class="btn btn-outline-primary btn-sm py-0 px-2" href="<?= e(base_url($sub['file_path'])) ?>" target="_blank">View PDF</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
