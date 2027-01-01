<?php
$page_title = 'Room Management & Allocation';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$success_msg = '';
$error_msg = '';

// Handle CREATE Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_room') {
    $hostel_id = (int) ($_POST['hostel_id'] ?? 1);
    $room_no = trim($_POST['room_no'] ?? '');
    $capacity = max(1, (int) ($_POST['capacity'] ?? 3));
    $facilities = trim($_POST['facilities'] ?? 'Bed, Cupboard, Study Table');

    if ($room_no === '') {
        $error_msg = 'Room number is required.';
    } else {
        try {
            $stmt = $conn->prepare('INSERT INTO rooms (hostel_id, room_no, capacity, occupied, facilities) VALUES (?, ?, ?, 0, ?)');
            $stmt->bind_param('isis', $hostel_id, $room_no, $capacity, $facilities);
            $stmt->execute();
            $stmt->close();
            $success_msg = 'Room "' . $room_no . '" created successfully.';
        } catch (mysqli_sql_exception $e) {
            $error_msg = $e->getCode() === 1062 ? 'That room number already exists.' : 'Could not create room.';
        }
    }
}

// Handle ALLOCATE Student to Room (with Room Full Check — Lab 10 Task 4)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'allocate_student') {
    $room_id = (int) ($_POST['room_id'] ?? 0);
    $student_id = (int) ($_POST['student_id'] ?? 0);

    $rstmt = $conn->prepare('SELECT r.*, h.hostel_name FROM rooms r JOIN hostels h ON r.hostel_id = h.id WHERE r.id = ? LIMIT 1');
    $rstmt->bind_param('i', $room_id);
    $rstmt->execute();
    $room = $rstmt->get_result()->fetch_assoc();
    $rstmt->close();

    if (!$room) {
        $error_msg = 'Selected room not found.';
    } elseif ((int) $room['occupied'] >= (int) $room['capacity']) {
        $error_msg = 'Room Full! ' . $room['room_no'] . ' has reached its maximum capacity (' . $room['occupied'] . '/' . $room['capacity'] . '). Allocation disabled.';
    } else {
        $conn->begin_transaction();
        try {
            $ustmt = $conn->prepare('UPDATE students SET hostel_no = ?, room_no = ? WHERE id = ?');
            $ustmt->bind_param('ssi', $room['hostel_name'], $room['room_no'], $student_id);
            $ustmt->execute();
            $ustmt->close();

            $ostmt = $conn->prepare('UPDATE rooms SET occupied = occupied + 1 WHERE id = ? AND occupied < capacity');
            $ostmt->bind_param('i', $room_id);
            $ostmt->execute();
            $ostmt->close();

            $conn->commit();
            $success_msg = 'Student assigned to ' . $room['hostel_name'] . ' — ' . $room['room_no'] . '.';
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $error_msg = 'Failed to allocate room.';
        }
    }
}

$hostels = $conn->query('SELECT * FROM hostels ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
$rooms = $conn->query('
    SELECT r.*, h.hostel_name
    FROM rooms r
    JOIN hostels h ON r.hostel_id = h.id
    ORDER BY h.id ASC, r.room_no ASC
')->fetch_all(MYSQLI_ASSOC);
$students = $conn->query('SELECT id, name, roll_no, class, room_no FROM students ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">Room Management &amp; Allocation</h1>
    <p class="mb-0">Create hostel rooms and assign students with automatic capacity checks.</p>
  </div>
</section>

<?php $admin_tab = 'rooms'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <?php if ($success_msg): ?>
    <div class="alert alert-success shadow-sm"><?= e($success_msg) ?></div>
  <?php endif; ?>
  <?php if ($error_msg): ?>
    <div class="alert alert-danger shadow-sm"><?= e($error_msg) ?></div>
  <?php endif; ?>

  <div class="row g-4 mb-5">
    <!-- CREATE Room -->
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-plus-square text-warning me-2"></i>Create New Room</h5>
        <form method="POST" action="rooms.php">
          <input type="hidden" name="action" value="create_room">
          <div class="mb-3">
            <label class="form-label fw-semibold">Hostel</label>
            <select name="hostel_id" class="form-select" required>
              <?php foreach ($hostels as $h): ?>
                <option value="<?= (int) $h['id'] ?>"><?= e($h['hostel_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-7">
              <label class="form-label fw-semibold">Room Number</label>
              <input type="text" name="room_no" class="form-control" placeholder="e.g., Room 302" required>
            </div>
            <div class="col-5">
              <label class="form-label fw-semibold">Capacity</label>
              <input type="number" name="capacity" class="form-control" min="1" max="10" value="3" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Facilities</label>
            <input type="text" name="facilities" class="form-control" value="Bed, Cupboard, Study Table">
          </div>
          <button type="submit" class="btn btn-navy w-100 fw-semibold">Create Room</button>
        </form>
      </div>
    </div>

    <!-- ALLOCATE Student -->
    <div class="col-lg-6">
      <div class="portal-card h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-person-plus text-warning me-2"></i>Assign Student to Room</h5>
        <form method="POST" action="rooms.php">
          <input type="hidden" name="action" value="allocate_student">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Student</label>
            <select name="student_id" class="form-select" required>
              <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>">
                  <?= e($s['name']) ?> (<?= e($s['roll_no']) ?>) — Current: <?= e($s['room_no'] ?: 'None') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Target Room</label>
            <select name="room_id" class="form-select" required>
              <?php foreach ($rooms as $r): ?>
                <?php $full = ((int) $r['occupied'] >= (int) $r['capacity']); ?>
                <option value="<?= (int) $r['id'] ?>" <?= $full ? 'disabled' : '' ?>>
                  <?= e($r['room_no']) ?> (<?= e($r['hostel_name']) ?>) — <?= (int) $r['occupied'] ?>/<?= (int) $r['capacity'] ?> <?= $full ? '— ROOM FULL' : '— Available' ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small class="text-muted">Rooms at full capacity are disabled automatically.</small>
          </div>
          <button type="submit" class="btn btn-gold w-100 fw-semibold">Allocate Room</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Room Occupancy Table -->
  <h3 class="section-heading">All Hostel Rooms &amp; Occupancy</h3>
  <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
    <table class="table table-striped table-hover table-oakwood align-middle mb-0">
      <thead>
        <tr><th>Room No</th><th>Hostel</th><th>Occupied / Capacity</th><th>Facilities</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rooms as $r): ?>
          <?php $full = ((int) $r['occupied'] >= (int) $r['capacity']); ?>
          <tr>
            <td class="fw-bold"><?= e($r['room_no']) ?></td>
            <td><?= e($r['hostel_name']) ?></td>
            <td><?= (int) $r['occupied'] ?> / <?= (int) $r['capacity'] ?></td>
            <td class="small"><?= e($r['facilities']) ?></td>
            <td>
              <?php if ($full): ?>
                <span class="badge bg-danger">Room Full</span>
              <?php else: ?>
                <span class="badge bg-success"><?= (int) $r['capacity'] - (int) $r['occupied'] ?> Seat(s) Open</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
