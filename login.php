<?php
$page_title = 'Portal Login';
$active_page = 'login';
require_once __DIR__ . '/includes/header.php';

$error_msg = '';
$info_msg = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'auth_required') {
        $info_msg = 'Please sign in to access your dashboard.';
    } elseif ($_GET['msg'] === 'unauthorized') {
        $error_msg = 'You do not have permission to view that page.';
    } elseif ($_GET['msg'] === 'logged_out') {
        $info_msg = 'You have been signed out.';
    }
}

$preset_role = $_GET['role'] ?? 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $selected_role = $_POST['role'] ?? '';

    if ($email === '' || $password === '' || !in_array($selected_role, ['student', 'parent', 'warden', 'teacher'], true)) {
        $error_msg = 'Please enter email, password, and select a valid role.';
    } else {
        $user = null;
        if ($selected_role === 'student') {
            $stmt = $conn->prepare('SELECT id, name, hostel_no, room_no, class, password_hash FROM students WHERE parent_email = ? OR roll_no = ? LIMIT 1');
            $stmt->bind_param('ss', $email, $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        } elseif ($selected_role === 'parent') {
            $stmt = $conn->prepare('SELECT id, parent_name AS name, student_id, password_hash FROM parents WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        } else {
            $stmt = $conn->prepare('SELECT id, name, department, password_hash FROM staff_users WHERE email = ? AND role = ? LIMIT 1');
            $stmt->bind_param('ss', $email, $selected_role);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $selected_role;
            $_SESSION['hostel_no'] = $user['hostel_no'] ?? '';
            $_SESSION['room_no'] = $user['room_no'] ?? '';
            $_SESSION['student_id'] = $selected_role === 'parent' ? (int) $user['student_id'] : (int) $user['id'];

            $redirect = match ($selected_role) {
                'warden' => 'admin/index.php',
                'teacher' => 'teacher/upload.php',
                'student' => 'student_dashboard.php',
                'parent' => 'parent_dashboard.php',
            };
            header('Location: ' . base_url($redirect));
            exit;
        } else {
            $error_msg = 'Invalid credentials for the selected role.';
        }
    }
}
?>

<section class="container py-5 my-md-3">
  <div class="row justify-content-center">
    <div class="col-xl-10">
      <div class="login-shell">
        <div class="row g-0">
          <div class="col-lg-5">
            <div class="login-aside d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                  <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Oakwood Logo" width="44" height="44" class="rounded-circle bg-white p-1">
                  <div>
                    <div class="fw-bold text-white lh-1">Oakwood Boarding</div>
                    <small style="color:#c5a059;font-size:0.68rem;letter-spacing:0.12em;text-transform:uppercase;">Murree Campus</small>
                  </div>
                </div>
                <h2 class="display-font text-white fw-bold mb-3">Unified Campus Portal</h2>
                <p class="small text-white text-opacity-75 mb-4">One secure workspace connecting students, families, faculty, and residential wardens across campus.</p>
                <div class="d-flex flex-column gap-3 small">
                  <div class="d-flex gap-2 align-items-start"><i class="bi bi-check2-circle mt-1" style="color:#c5a059;"></i><span><strong>Students:</strong> Timetable, assignments &amp; fee history</span></div>
                  <div class="d-flex gap-2 align-items-start"><i class="bi bi-check2-circle mt-1" style="color:#c5a059;"></i><span><strong>Parents:</strong> Real-time attendance &amp; challan status</span></div>
                  <div class="d-flex gap-2 align-items-start"><i class="bi bi-check2-circle mt-1" style="color:#c5a059;"></i><span><strong>Wardens:</strong> Rooms, notices, attendance &amp; directory</span></div>
                  <div class="d-flex gap-2 align-items-start"><i class="bi bi-check2-circle mt-1" style="color:#c5a059;"></i><span><strong>Teachers:</strong> Assignment publishing &amp; review</span></div>
                </div>
              </div>
              <div class="pt-4 mt-4 border-top border-white border-opacity-10 small text-white text-opacity-75">
                Need assistance? Email <strong class="text-white">info@oakwood.edu.pk</strong>
              </div>
            </div>
          </div>

          <div class="col-lg-7 p-4 p-md-5 bg-white">
            <h3 class="fw-bold mb-1">Sign in to your account</h3>
            <p class="small text-muted mb-4">Select your portal role and enter your credentials to continue.</p>

            <?php if ($info_msg): ?>
              <div class="alert alert-info small py-2"><?= e($info_msg) ?></div>
            <?php endif; ?>
            <?php if ($error_msg): ?>
              <div class="alert alert-danger small py-2"><?= e($error_msg) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
              <div class="mb-3">
                <label for="loginRole" class="form-label">Account Role</label>
                <select id="loginRole" name="role" class="form-select" required>
                  <option value="student" <?= $preset_role === 'student' ? 'selected' : '' ?>>Student</option>
                  <option value="parent" <?= $preset_role === 'parent' ? 'selected' : '' ?>>Parent</option>
                  <option value="warden" <?= $preset_role === 'warden' ? 'selected' : '' ?>>Warden (Administration)</option>
                  <option value="teacher" <?= $preset_role === 'teacher' ? 'selected' : '' ?>>Teacher (Faculty)</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="loginEmail" class="form-label">Email Address or Student Roll No</label>
                <input type="text" id="loginEmail" name="email" class="form-control" placeholder="name@oakwood.edu.pk" required>
              </div>
              <div class="mb-4">
                <label for="loginPassword" class="form-label">Password</label>
                <input type="password" id="loginPassword" name="password" class="form-control" placeholder="Enter your password" required>
              </div>
              <button type="submit" class="btn btn-navy w-100 py-2">
                Sign In <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
