<?php
$page_title = 'Weekly Mess Menu';
$active_page = 'mess';
require_once __DIR__ . '/includes/header.php';

$menu_rows = $conn->query("
    SELECT * FROM mess_menu
    ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')
")->fetch_all(MYSQLI_ASSOC);

$today_name = date('l');
?>

<section class="page-banner">
  <div class="container">
    <h1 class="fw-bold mb-1">Weekly Boarding Mess Menu</h1>
    <p class="mb-0 text-light text-opacity-75">Balanced, nutritious meals prepared fresh daily in our Central Dining Hall.</p>
  </div>
</section>

<section class="container py-5">
  <!-- LAB 06: Button "Check Today's Mess Menu" via Date() -->
  <div class="portal-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h5 class="fw-bold mb-1">Quick Check: Today's Menu</h5>
        <p class="small text-muted mb-0">View breakfast, lunch, and dinner served today in the dining hall.</p>
      </div>
      <button type="button" id="checkTodayMessBtn" class="btn btn-gold fw-semibold px-4">
        <i class="bi bi-calendar-event me-1"></i>Check Today's Mess Menu
      </button>
    </div>
    <div id="todayMessOutput" class="alert alert-light border border-warning mt-3 mb-0 d-none"></div>
  </div>

  <!-- LAB 04: 7-Column CSS Grid Weekly Mess Menu -->
  <h2 class="section-heading">Full Weekly Schedule</h2>
  <div class="mess-grid mb-5">
    <?php foreach ($menu_rows as $row): ?>
      <?php $is_today = ($row['day'] === $today_name); ?>
      <div class="mess-day-card <?= $is_today ? 'today-highlight' : '' ?>">
        <h6>
          <?= e($row['day']) ?>
          <?php if ($is_today): ?>
            <span class="badge bg-warning text-dark float-end" style="font-size:0.62rem;">Today</span>
          <?php endif; ?>
        </h6>
        <div>
          <div class="mess-meal-label">Breakfast</div>
          <div class="mess-meal-value"><?= e($row['breakfast']) ?></div>
        </div>
        <div>
          <div class="mess-meal-label">Lunch</div>
          <div class="mess-meal-value"><?= e($row['lunch']) ?></div>
        </div>
        <div>
          <div class="mess-meal-label">Dinner</div>
          <div class="mess-meal-value"><?= e($row['dinner']) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- LAB 13: AJAX Fetch API (No Page Reload) Mess Menu by Day -->
  <div class="portal-card">
    <div class="row align-items-center g-3">
      <div class="col-md-7">
        <h4 class="fw-bold mb-1">Menu by Day</h4>
        <p class="small text-muted mb-0">Choose any day of the week to preview the dining hall schedule instantly.</p>
      </div>
      <div class="col-md-5">
        <label for="ajaxMessDay" class="form-label small fw-semibold mb-1">Select Day</label>
        <select id="ajaxMessDay" class="form-select">
          <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day): ?>
            <option value="<?= e($day) ?>" <?= $day === $today_name ? 'selected' : '' ?>><?= e($day) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div id="ajaxMessResult" class="mt-3"></div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
