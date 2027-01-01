<?php
$page_title = 'Manage Staff & Teachers';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$success_msg = '';
$error_msg = '';
$current_user_id = (int) ($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_staff') {
        $name = trim($_POST['name'] ?? '');
        $email = trim(strtolower($_POST['email'] ?? ''));
        $role = $_POST['role'] ?? 'teacher';
        $department = trim($_POST['department'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $error_msg = 'Name, email, and password are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = 'Please enter a valid email address.';
        } elseif (!in_array($role, ['teacher', 'warden'], true)) {
            $error_msg = 'Please select a valid role.';
        } elseif (strlen($password) < 6) {
            $error_msg = 'Password must be at least 6 characters long.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            try {
                $stmt = $conn->prepare('INSERT INTO staff_users (name, email, role, department, password_hash) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('sssss', $name, $email, $role, $department, $hash);
                $stmt->execute();
                $stmt->close();
                $success_msg = ucfirst($role) . ' account for "' . $name . '" created successfully.';
            } catch (mysqli_sql_exception $ex) {
                $error_msg = $ex->getCode() === 1062
                    ? 'A staff account with that email already exists.'
                    : 'Could not create staff account. Please try again.';
            }
        }
    } elseif ($action === 'delete_staff') {
        $staff_id = (int) ($_POST['staff_id'] ?? 0);
        if ($staff_id === $current_user_id) {
            $error_msg = 'You cannot delete your own currently signed-in account.';
        } elseif ($staff_id > 0) {
            $stmt = $conn->prepare('DELETE FROM staff_users WHERE id = ?');
            $stmt->bind_param('i', $staff_id);
            $stmt->execute();
            $deleted = $stmt->affected_rows;
            $stmt->close();
            $success_msg = $deleted > 0 ? 'Staff account removed.' : 'Account not found.';
        }
    }
}

$staff_list = $conn->query('SELECT id, name, email, role, department, created_at FROM staff_users ORDER BY role ASC, id ASC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Staff &amp; Teachers</h1>
    <p class="mb-0">Add new faculty or warden accounts and manage portal access.</p>
  </div>
</section>

<?php $admin_tab = 'staff'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>

  <?php if ($success_msg): ?><div class="alert alert-success small"><?= e($success_msg) ?></div><?php endif; ?>
  <?php if ($error_msg): ?><div class="alert alert-danger small"><?= e($error_msg) ?></div><?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="portal-card">
        <h5 class="fw-bold mb-3">Add New Staff Account</h5>
        <form method="POST" action="staff.php">
          <input type="hidden" name="action" value="create_staff">
          <div class="mb-3">
            <label for="staffName" class="form-label">Full Name *</label>
            <input type="text" id="staffName" name="name" class="form-control" placeholder="e.g., Mr. Usman Tariq" required>
          </div>
          <div class="mb-3">
            <label for="staffEmail" class="form-label">Email Address *</label>
            <input type="email" id="staffEmail" name="email" class="form-control" placeholder="usman@oakwood.edu.pk" required>
          </div>
          <div class="mb-3">
            <label for="staffRole" class="form-label">Role *</label>
            <select id="staffRole" name="role" class="form-select" required>
              <option value="teacher" selected>Teacher (Faculty)</option>
              <option value="warden">Warden (Administration)</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="staffDept" class="form-label">Department / Subject</label>
            <input type="text" id="staffDept" name="department" class="form-control" placeholder="e.g., Physics & Mathematics">
          </div>
          <div class="mb-3">
            <label for="staffPass" class="form-label">Temporary Password (min 6 chars) *</label>
            <input type="password" id="staffPass" name="password" class="form-control" minlength="6" placeholder="Set login password" required>
          </div>
          <button type="submit" class="btn btn-gold w-100">Create Staff Account</button>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="portal-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Registered Staff Directory</h5>
          <span class="badge badge-soft-navy rounded-pill px-3 py-1"><?= count($staff_list) ?> Total</span>
        </div>
        <div class="table-responsive rounded-3 border overflow-hidden">
          <table class="table table-hover table-oakwood align-middle mb-0">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($staff_list as $st): ?>
                <?php $is_self = ((int) $st['id'] === $current_user_id); ?>
                <tr>
                  <td class="fw-semibold text-nowrap">
                    <?= e($st['name']) ?>
                    <?php if ($is_self): ?>
                      <span class="badge badge-soft-success rounded-pill ms-1" style="font-size:0.65rem;">You</span>
                    <?php endif; ?>
                  </td>
                  <td class="small text-muted text-nowrap"><?= e($st['email']) ?></td>
                  <td class="text-nowrap">
                    <span class="badge rounded-pill <?= $st['role'] === 'warden' ? 'badge-soft-gold' : 'badge-soft-navy' ?>">
                      <?= e(ucfirst($st['role'])) ?>
                    </span>
                  </td>
                  <td class="small"><?= e($st['department'] ?: '—') ?></td>
                  <td class="text-end text-nowrap">
                    <?php if ($is_self): ?>
                      <span class="small text-muted">—</span>
                    <?php else: ?>
                      <form method="POST" action="staff.php" class="d-inline" onsubmit="return confirm('Remove this staff account?');">
                        <input type="hidden" name="action" value="delete_staff">
                        <input type="hidden" name="staff_id" value="<?= (int) $st['id'] ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Delete">
                          <i class="bi bi-trash3"></i>
                        </button>
                      </form>
                    <?php endif; ?>
                  </td>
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
