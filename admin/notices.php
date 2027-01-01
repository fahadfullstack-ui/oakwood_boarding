<?php
$page_title = 'Manage Notices';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create_notice') {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? 'Hostel';
        $message = trim($_POST['message'] ?? '');
        $allowed = ['Hostel', 'Mess', 'Academic', 'Fees'];

        if ($title === '' || $message === '' || !in_array($category, $allowed, true)) {
            $error_msg = 'Please enter a valid notice title, category, and message.';
        } else {
            $stmt = $conn->prepare('INSERT INTO notices (title, category, message) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $title, $category, $message);
            $stmt->execute();
            $stmt->close();
            $success_msg = 'Notice published and now live on the campus portal.';
        }
    } elseif ($action === 'delete_notice') {
        $id = (int) ($_POST['notice_id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM notices WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        $success_msg = 'Notice removed.';
    }
}

$notices = $conn->query('SELECT * FROM notices ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Campus Notices</h1>
    <p class="mb-0">Publish announcements shown instantly across the home page notice board.</p>
  </div>
</section>

<?php $admin_tab = 'notices'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <?php if ($success_msg): ?><div class="alert alert-success small"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger small"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Publish New Notice</h5>
        <form method="POST" action="notices.php">
          <input type="hidden" name="action" value="create_notice">
          <div class="mb-3">
            <label class="form-label">Notice Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g., Winter Uniform Schedule" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
              <option value="Hostel">Hostel</option>
              <option value="Mess">Mess</option>
              <option value="Academic">Academic</option>
              <option value="Fees">Fees</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" rows="4" class="form-control" placeholder="Write the announcement details..." required></textarea>
          </div>
          <button type="submit" class="btn btn-gold w-100">Publish Notice</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Published Notices</h5>
        <?php if (empty($notices)): ?>
          <p class="text-muted small mb-0">No notices published yet.</p>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($notices as $n): ?>
              <div class="notice-card d-flex justify-content-between align-items-start gap-3">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <strong class="text-dark"><?= e($n['title']) ?></strong>
                    <span class="badge badge-soft-navy rounded-pill"><?= e($n['category']) ?></span>
                  </div>
                  <p class="small text-muted mb-1"><?= e($n['message']) ?></p>
                  <small class="text-muted" style="font-size:0.74rem;"><?= e($n['created_at']) ?></small>
                </div>
                <form method="POST" action="notices.php" onsubmit="return confirm('Delete this notice?');">
                  <input type="hidden" name="action" value="delete_notice">
                  <input type="hidden" name="notice_id" value="<?= (int) $n['id'] ?>">
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete"><i class="bi bi-trash3"></i></button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
