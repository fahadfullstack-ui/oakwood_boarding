<?php
$page_title = 'Admissions';
$active_page = 'admission';
require_once __DIR__ . '/includes/header.php';

$success_msg = '';
$error_msg = '';

// LAB 08 & 09: Handle POST Admission Form Submission -> Insert into MySQL (Prepared Statements)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = trim($_POST['student_name'] ?? '');
    $age = (int) ($_POST['age'] ?? 0);
    $class_applying = trim($_POST['class_applying'] ?? '');
    $previous_school = trim($_POST['previous_school'] ?? '');
    $roll_no = strtoupper(trim($_POST['roll_no'] ?? ''));
    $hostel_pref = trim($_POST['hostel_preference'] ?? '');
    $parent_name = trim($_POST['parent_name'] ?? '');
    $parent_email = trim($_POST['parent_email'] ?? '');
    $parent_phone = trim($_POST['parent_phone'] ?? '');
    $medical_history = trim($_POST['medical_history'] ?? '');
    $why_join = trim($_POST['why_join'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($student_name === '' || $parent_name === '' || $roll_no === '' || $parent_email === '' || $password === '') {
        $error_msg = 'Please fill in all required fields.';
    } elseif ($age < 8 || $age > 18) {
        $error_msg = 'Student age must be between 8 and 18 years.';
    } elseif (!preg_match('/^OAK-\d{4}-\d{3}$/', $roll_no)) {
        $error_msg = 'Roll No must follow the format OAK-2026-001.';
    } elseif (!filter_var($parent_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please provide a valid Parent Email address.';
    } elseif (!preg_match('/^03[0-9]{9}$/', $parent_phone)) {
        $error_msg = 'Parent Phone must be a valid 11-digit Pakistani mobile number (e.g., 03001234567).';
    } elseif (strlen($password) < 6) {
        $error_msg = 'Password must be at least 6 characters long.';
    } else {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare('
                INSERT INTO students
                (name, age, class, previous_school, roll_no, hostel_no, room_no, medical_history, parent_email, password_hash)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $room_placeholder = 'Pending Allocation';
            $notes = $medical_history . ($why_join !== '' ? "\nMotivation: " . $why_join : '');
            $stmt->bind_param(
                'sissssssss',
                $student_name,
                $age,
                $class_applying,
                $previous_school,
                $roll_no,
                $hostel_pref,
                $room_placeholder,
                $notes,
                $parent_email,
                $password_hash
            );
            $stmt->execute();
            $student_id = (int) $conn->insert_id;
            $stmt->close();

            $pstmt = $conn->prepare('
                INSERT INTO parents (student_id, parent_name, email, phone, password_hash)
                VALUES (?, ?, ?, ?, ?)
            ');
            $pstmt->bind_param('issss', $student_id, $parent_name, $parent_email, $parent_phone, $password_hash);
            $pstmt->execute();
            $pstmt->close();

            // Create initial October fee record based on class & hostel
            $tuition_map = ['5th'=>12000,'6th'=>13000,'7th'=>14000,'8th'=>15500,'9th'=>17000,'10th'=>18500];
            $hostel_map = ['Hostel A'=>9000,'Hostel B'=>10000,'Hostel C'=>12000];
            $total_fee = ($tuition_map[$class_applying] ?? 12000) + ($hostel_map[$hostel_pref] ?? 9000) + 3000;
            $month = date('F Y');
            $due_date = date('Y-m-t');
            $fstmt = $conn->prepare('INSERT INTO fees (student_id, month, amount, due_date, status) VALUES (?, ?, ?, ?, "Due")');
            $fstmt->bind_param('isds', $student_id, $month, $total_fee, $due_date);
            $fstmt->execute();
            $fstmt->close();

            $conn->commit();
            $success_msg = 'Welcome to Oakwood, ' . $student_name . '! Your Hostel: ' . $hostel_pref . ' (Roll No: ' . $roll_no . '). Your admission has been saved to the database.';
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            if ($ex->getCode() === 1062) {
                $error_msg = 'That Roll No or Parent Email is already registered.';
            } else {
                $error_msg = 'Could not save admission right now. Please try again.';
            }
        }
    }
}
?>

<section class="page-banner">
  <div class="container">
    <h1 class="fw-bold mb-1">Boarding Admission Form</h1>
    <p class="mb-0 text-light text-opacity-75">Apply online for residential boarding admission for Classes 5th through 10th.</p>
  </div>
</section>

<section class="container py-5">
  <?php if ($success_msg): ?>
    <div class="alert alert-success d-flex align-items-center shadow-sm">
      <i class="bi bi-check-circle-fill fs-4 me-3"></i>
      <div><?= e($success_msg) ?></div>
    </div>
  <?php endif; ?>
  <?php if ($error_msg): ?>
    <div class="alert alert-danger d-flex align-items-center shadow-sm">
      <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
      <div><?= e($error_msg) ?></div>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Main Admission Form -->
    <div class="col-lg-8">
      <div class="portal-card">
        <h3 class="fw-bold mb-3" style="color:#0b1f3a;">Student &amp; Parent Registration</h3>
        <div id="jsValidationError" class="alert alert-danger d-none small"></div>

        <form id="admissionForm" method="POST" action="admission.php" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="studentName" class="form-label fw-semibold">Student Name *</label>
              <input type="text" id="studentName" name="student_name" class="form-control" placeholder="e.g., Ayesha Khan" required>
            </div>
            <div class="col-md-3">
              <label for="age" class="form-label fw-semibold">Age (8–18) *</label>
              <input type="number" id="age" name="age" class="form-control" min="8" max="18" value="13" required>
            </div>
            <div class="col-md-3">
              <label for="classApplying" class="form-label fw-semibold">Class Applying *</label>
              <select id="classApplying" name="class_applying" class="form-select" required>
                <option value="5th">5th</option>
                <option value="6th">6th</option>
                <option value="7th">7th</option>
                <option value="8th" selected>8th</option>
                <option value="9th">9th</option>
                <option value="10th">10th</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="rollNo" class="form-label fw-semibold">Roll No *</label>
              <input type="text" id="rollNo" name="roll_no" class="form-control" placeholder="e.g., OAK-2026-010" required>
            </div>
            <div class="col-md-6">
              <label for="previousSchool" class="form-label fw-semibold">Previous School</label>
              <input type="text" id="previousSchool" name="previous_school" class="form-control" placeholder="e.g., City School Faisalabad">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold d-block">Hostel Preference *</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="hostel_preference" id="hostelA" value="Hostel A" checked>
                <label class="form-check-label" for="hostelA">Hostel A (Junior/Middle)</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="hostel_preference" id="hostelB" value="Hostel B">
                <label class="form-check-label" for="hostelB">Hostel B (Senior)</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="hostel_preference" id="hostelC" value="Hostel C">
                <label class="form-check-label" for="hostelC">Hostel C (Scholars)</label>
              </div>
            </div>

            <!-- LAB 06: DOM Room Availability Box -->
            <div class="col-12">
              <div id="roomAvailabilityBox" class="alert alert-warning py-2 px-3 small mb-0"></div>
            </div>

            <div class="col-md-4">
              <label for="parentName" class="form-label fw-semibold">Parent Name *</label>
              <input type="text" id="parentName" name="parent_name" class="form-control" placeholder="e.g., Tariq Mahmood" required>
            </div>
            <div class="col-md-4">
              <label for="parentEmail" class="form-label fw-semibold">Parent Email *</label>
              <input type="email" id="parentEmail" name="parent_email" class="form-control" placeholder="parent@example.com" required>
            </div>
            <div class="col-md-4">
              <label for="parentPhone" class="form-label fw-semibold">Parent Phone *</label>
              <input type="tel" id="parentPhone" name="parent_phone" class="form-control" pattern="^03[0-9]{9}$" placeholder="03001234567" required>
            </div>

            <div class="col-12">
              <label for="medicalHistory" class="form-label fw-semibold">Medical History</label>
              <textarea id="medicalHistory" name="medical_history" rows="2" class="form-control" placeholder="Allergies, medications, or special care instructions..."></textarea>
            </div>

            <!-- LAB 06: Live Character Counter -->
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center">
                <label for="whyJoin" class="form-label fw-semibold mb-1">Why do you want to join boarding?</label>
                <small id="charCounter" class="text-muted">0 / 200 characters</small>
              </div>
              <textarea id="whyJoin" name="why_join" rows="2" maxlength="200" class="form-control" placeholder="Briefly share your goals at Oakwood (max 200 characters)..."></textarea>
            </div>

            <div class="col-md-6">
              <label for="password" class="form-label fw-semibold">Portal Password (min 6 chars) *</label>
              <input type="password" id="password" name="password" class="form-control" minlength="6" placeholder="Used for Student & Parent login" required>
            </div>
            <div class="col-md-6 d-flex align-items-end">
              <button type="submit" class="btn btn-gold w-100 fw-semibold py-2">
                <i class="bi bi-send-check me-1"></i>Submit Admission Application
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Side Panel: Fees Calculator (Lab 07) -->
    <div class="col-lg-4">
      <div class="portal-card mb-4">
        <h5 class="fw-bold mb-2"><i class="bi bi-calculator text-warning me-2"></i>Monthly Fees Calculator</h5>
        <p class="small text-muted">Auto-updates based on your selected Class and Hostel Preference (Tuition + Hostel + Mess).</p>
        <div class="mb-3">
          <label for="calcHostelType" class="form-label small fw-semibold">Compare Hostel Type</label>
          <select id="calcHostelType" class="form-select form-select-sm">
            <option value="">Use selected hostel</option>
            <option value="Hostel A">Hostel A (Rs. 9,000)</option>
            <option value="Hostel B">Hostel B (Rs. 10,000)</option>
            <option value="Hostel C">Hostel C (Rs. 12,000)</option>
          </select>
        </div>
        <div id="feeBreakdown" class="p-3 rounded bg-light border"></div>
      </div>

      <div class="portal-card">
        <h5 class="fw-bold mb-2"><i class="bi bi-shield-check text-success me-2"></i>What Happens Next?</h5>
        <ol class="small text-muted ps-3 mb-0">
          <li class="mb-1">Your application is submitted for Admissions Office and Warden review.</li>
          <li class="mb-1">A hostel room is assigned based on current availability.</li>
          <li>Once approved, sign in anytime through the <a href="<?= e(base_url('login.php')) ?>">Portal Login</a> page.</li>
        </ol>
      </div>
    </div>
  </div>

  <!-- LAB 07: LocalStorage Saved Admissions Table -->
  <div class="portal-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="fw-bold mb-0">Recent Applications</h5>
        <small class="text-muted">Quick summary of applications submitted during your visit.</small>
      </div>
      <button type="button" id="clearLocalBtn" class="btn btn-outline-danger btn-sm">Clear Local List</button>
    </div>
    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle mb-0">
        <thead>
          <tr><th>#</th><th>Roll No</th><th>Student Name</th><th>Class</th><th>Hostel</th><th>Parent Email</th></tr>
        </thead>
        <tbody id="localAdmissionsBody"></tbody>
      </table>
    </div>
  </div>

  <!-- LAB 02: Embedded Video & Google Map iframe of Murree -->
  <div class="row g-4 mt-2">
    <div class="col-md-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-play-circle-fill text-warning me-2"></i>A Day in Boarding School</h5>
        <div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark">
          <video controls preload="metadata" poster="<?= e(base_url('assets/images/hostel.jpg')) ?>" class="w-100 h-100" style="object-fit: cover;">
            <source src="<?= e(base_url('assets/media/day-in-boarding-school.mp4')) ?>" type="video/mp4">
            Your browser does not support HTML5 video.
          </video>
        </div>
        <small class="text-muted d-block mt-2">Take a glimpse into daily academics, sports, and hostel life at Oakwood Murree.</small>
      </div>
    </div>
    <div class="col-md-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Murree Campus Location</h5>
        <div class="ratio ratio-16x9 rounded overflow-hidden border">
          <iframe src="https://maps.google.com/maps?q=Murree,Pakistan&t=&z=13&ie=UTF8&iwloc=&output=embed" title="Oakwood Murree Campus Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <small class="text-muted d-block mt-2">Mall Road, Murree Hills, Punjab, Pakistan.</small>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
