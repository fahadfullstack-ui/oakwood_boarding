<?php
$page_title = 'Home';
$active_page = 'home';
require_once __DIR__ . '/includes/header.php';

$hostels = $conn->query('SELECT * FROM hostels ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
$rooms = $conn->query('
    SELECT r.*, h.hostel_name
    FROM rooms r
    JOIN hostels h ON r.hostel_id = h.id
    ORDER BY r.room_no ASC
    LIMIT 4
')->fetch_all(MYSQLI_ASSOC);
?>

<section id="campusCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#campusCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#campusCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#campusCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="<?= e(base_url('assets/images/hostel.jpg')) ?>" alt="Oakwood Hostel Building in Murree">
      <div class="carousel-caption">
        <div class="hero-eyebrow"><i class="bi bi-award"></i>Home Away From Home &bull; Murree</div>
        <h1 class="display-4">Oakwood Boarding Institute</h1>
        <p class="lead">A distinguished residential school nurturing 500+ students with academic rigor, discipline, and dedicated pastoral care.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a href="<?= e(base_url('admission.php')) ?>" class="btn btn-gold px-4 py-2"><i class="bi bi-arrow-up-right me-1"></i>Apply for Admission</a>
          <a href="<?= e(base_url('login.php')) ?>" class="btn btn-outline-light px-4 py-2"><i class="bi bi-person-lock me-1"></i>Portal Login</a>
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <img src="<?= e(base_url('assets/images/classroom.jpg')) ?>" alt="Modern Boarding Classrooms">
      <div class="carousel-caption">
        <div class="hero-eyebrow"><i class="bi bi-book"></i>Academic Excellence</div>
        <h2 class="display-4">Focused Learning &amp; Digital Homework</h2>
        <p class="lead">Small class cohorts, experienced faculty, and streamlined coursework tracking for Classes 5th through 10th.</p>
        <a href="<?= e(base_url('about.php')) ?>" class="btn btn-gold px-4 py-2 mt-3">Explore Campus Life</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="<?= e(base_url('assets/images/playground.jpg')) ?>" alt="Campus Sports Playground">
      <div class="carousel-caption">
        <div class="hero-eyebrow"><i class="bi bi-compass"></i>Balanced Living</div>
        <h2 class="display-4">Athletics, Wellness &amp; Nutrition</h2>
        <p class="lead">Structured evening athletics, nutritious seven-day dining schedules, and round-the-clock warden supervision.</p>
        <a href="<?= e(base_url('mess_menu.php')) ?>" class="btn btn-gold px-4 py-2 mt-3">View Dining Schedule</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#campusCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#campusCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</section>

<!-- Important Campus Updates -->
<section class="container mt-4">
  <div class="row g-3">
    <div class="col-md-6">
      <div class="alert-modern d-flex align-items-center gap-3">
        <div class="role-tile-icon mb-0 flex-shrink-0" style="width:42px;height:42px;background:rgba(197,160,89,0.16);color:#8a671e;">
          <i class="bi bi-calendar-event"></i>
        </div>
        <div class="small">
          <strong class="d-block text-dark">Fees Due — Last Date 30th Oct</strong>
          <span class="text-muted">Parents can review monthly fee status directly inside the Parent Portal.</span>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="alert-modern danger-accent d-flex align-items-center gap-3">
        <div class="role-tile-icon mb-0 flex-shrink-0" style="width:42px;height:42px;background:rgba(220,38,38,0.1);color:#b91c1c;">
          <i class="bi bi-door-closed"></i>
        </div>
        <div class="small">
          <strong class="d-block text-dark">Room Full Notice — Room 102</strong>
          <span class="text-muted">Hostel A, Room 102 is at full capacity (2/2 occupied). Please select an open wing.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Residential Hostels + Live Notice Board -->
<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-6">
      <h2 class="section-heading">Residential Hostels</h2>
      <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
        <?php foreach ($hostels as $hostel): ?>
          <li class="hostel-list-item">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-1">
              <h5 class="fw-bold mb-0 fs-6"><?= e($hostel['hostel_name']) ?></h5>
              <span class="badge badge-soft-navy rounded-pill px-3 py-1">Warden: <?= e($hostel['warden_name']) ?></span>
            </div>
            <p class="small text-muted mb-0"><?= e($hostel['description']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="col-lg-6">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="section-heading mb-0">Campus Notices</h2>
        <span class="badge badge-soft-success rounded-pill px-3 py-1"><i class="bi bi-dot"></i>Live Feed</span>
      </div>
      <div id="liveNoticeBoard" class="mt-3">
        <div class="text-muted small"><span class="spinner-border spinner-border-sm me-1"></span>Loading notices...</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Hostel Rooms -->
<section class="bg-white py-5 border-top border-bottom">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
      <div>
        <h2 class="section-heading mb-1">Featured Hostel Rooms</h2>
        <p class="text-muted small mb-0">Current room availability and amenities across our residential wings.</p>
      </div>
      <a href="<?= e(base_url('admission.php')) ?>" class="btn btn-navy btn-sm px-3">Reserve a Seat <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($rooms as $room): ?>
        <?php $is_full = ((int) $room['occupied'] >= (int) $room['capacity']); ?>
        <div class="col-md-6 col-lg-3">
          <div class="room-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5 class="mb-0"><?= e($room['room_no']) ?></h5>
              <span class="badge rounded-pill <?= $is_full ? 'badge-soft-danger' : 'badge-soft-success' ?>">
                <?= $is_full ? 'Room Full' : ((int) $room['capacity'] - (int) $room['occupied']) . ' Open' ?>
              </span>
            </div>
            <p class="small text-muted mb-2"><i class="bi bi-building me-1"></i><?= e($room['hostel_name']) ?></p>
            <p class="small mb-2"><strong>Capacity:</strong> <?= e($room['occupied']) ?> / <?= e($room['capacity']) ?> occupied</p>
            <p class="small text-muted mb-0"><strong>Facilities:</strong> <?= e($room['facilities']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Daily Boarding Routine -->
<section class="container py-5">
  <h2 class="section-heading">Daily Boarding Routine</h2>
  <div class="table-responsive rounded-4 border shadow-sm overflow-hidden bg-white">
    <table class="table table-hover table-oakwood align-middle mb-0">
      <thead>
        <tr>
          <th style="width: 22%;">Time</th>
          <th style="width: 38%;">Activity</th>
          <th style="width: 40%;">Location / Supervision</th>
        </tr>
      </thead>
      <tbody>
        <tr><td class="fw-semibold">6:00 AM</td><td>Wakeup &amp; Morning Assembly</td><td class="text-muted">Hostel Wings &mdash; Duty Warden</td></tr>
        <tr><td class="fw-semibold">7:00 AM</td><td>Breakfast</td><td class="text-muted">Central Dining Hall</td></tr>
        <tr><td class="fw-semibold">8:00 AM</td><td>Classes &amp; Practicals</td><td class="text-muted">Academic Block (Classes 5th&ndash;10th)</td></tr>
        <tr><td class="fw-semibold">1:30 PM</td><td>Lunch &amp; Rest</td><td class="text-muted">Central Dining Hall / Hostels</td></tr>
        <tr><td class="fw-semibold">6:00 PM</td><td>Sports &amp; Physical Training</td><td class="text-muted">Main Playground &mdash; Sports Coach</td></tr>
        <tr><td class="fw-semibold">7:30 PM</td><td>Evening Prep &amp; Dinner</td><td class="text-muted">Study Hall / Dining Hall</td></tr>
        <tr><td class="fw-semibold">9:00 PM</td><td>Lights Off</td><td class="text-muted">All Hostels &mdash; Night Roll Call</td></tr>
      </tbody>
    </table>
  </div>
</section>

<!-- Executive Role Portals -->
<section class="container pb-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-shield-check"></i></div>
        <h5 class="fw-bold mb-2">Warden Portal</h5>
        <p class="small text-muted mb-4 flex-grow-1">Manage hostel rooms, monitor capacity limits, publish notices, record attendance, and review student submissions.</p>
        <a href="<?= e(base_url('login.php?role=warden')) ?>" class="btn btn-navy btn-sm align-self-start px-4">Access Warden Panel</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-mortarboard"></i></div>
        <h5 class="fw-bold mb-2">Student Portal</h5>
        <p class="small text-muted mb-4 flex-grow-1">Review your daily class timetable, download teacher assignments, submit completed coursework, and track fees.</p>
        <a href="<?= e(base_url('login.php?role=student')) ?>" class="btn btn-navy btn-sm align-self-start px-4">Access Student Portal</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="role-tile">
        <div class="role-tile-icon"><i class="bi bi-people"></i></div>
        <h5 class="fw-bold mb-2">Parent Portal</h5>
        <p class="small text-muted mb-4 flex-grow-1">Track child attendance, view monthly fee challans, and stay informed with live campus updates from home.</p>
        <a href="<?= e(base_url('login.php?role=parent')) ?>" class="btn btn-navy btn-sm align-self-start px-4">Access Parent Portal</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
