<?php
$page_title = 'Update / Delete Student';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int) ($_POST['student_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'update_room') {
        $new_room = trim($_POST['room_no'] ?? '');
        $new_hostel = trim($_POST['hostel_no'] ?? '');
        $stmt = $conn->prepare('UPDATE students SET hostel_no = ?, room_no = ? WHERE id = ?');
        $stmt->bind_param('ssi', $new_hostel, $new_room, $student_id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        $success_msg = $affected >= 0 ? 'Student room allocation updated successfully.' : 'No changes made.';
    } elseif ($action === 'delete_student') {
        $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
        $stmt->bind_param('i', $student_id);
        $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();
        if ($deleted > 0) {
            $success_msg = 'Student ID #' . $student_id . ' deleted successfully.';
        } else {
            $error_msg = 'Student record not found.';
        }
    }
}

$students = $conn->query('SELECT id, name, roll_no, hostel_no, room_no FROM students ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Update Room / Delete Student</h1>
    <p class="mb-0">Update room allocations or remove student records from the directory.</p>
  </div>
</section>

<?php $admin_tab = 'manage'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <?php if ($success_msg): ?><div class="alert alert-success"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-pencil-square text-warning me-2"></i>Update Room Allocation</h5>
        <form method="POST" action="update_delete.php">
          <input type="hidden" name="action" value="update_room">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Student</label>
            <select name="student_id" class="form-select" required>
              <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>">#<?= (int) $s['id'] ?> — <?= e($s['name']) ?> (<?= e($s['roll_no']) ?> | <?= e($s['room_no']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">New Hostel</label>
            <select name="hostel_no" class="form-select" required>
              <option value="Hostel A">Hostel A</option>
              <option value="Hostel B">Hostel B</option>
              <option value="Hostel C">Hostel C</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">New Room Number</label>
            <input type="text" name="room_no" class="form-control" placeholder="e.g., Room 301" required>
          </div>
          <button type="submit" class="btn btn-gold w-100 fw-semibold">Update Room</button>
        </form>
      </div>
    </div>

    <div class="col-md-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3 text-danger"><i class="bi bi-trash3 me-2"></i>Delete Student Record</h5>
        <form method="POST" action="update_delete.php" onsubmit="return confirm('Are you sure you want to permanently delete this student?');">
          <input type="hidden" name="action" value="delete_student">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Student to Remove</label>
            <select name="student_id" class="form-select" required>
              <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>">#<?= (int) $s['id'] ?> — <?= e($s['name']) ?> (<?= e($s['roll_no']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="alert alert-warning small">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>Deleting a student will also permanently remove their linked parent, fee, attendance, and homework submission records.
          </div>
          <button type="submit" class="btn btn-danger w-100 fw-semibold">Delete Student</button>
        </form>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
