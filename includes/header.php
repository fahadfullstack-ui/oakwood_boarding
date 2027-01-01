<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

$page_title = $page_title ?? 'Oakwood Boarding Institute';
$active_page = $active_page ?? '';
$role = $_SESSION['role'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;

$dashboard_link = match ($role) {
    'warden' => base_url('admin/index.php'),
    'teacher' => base_url('teacher/upload.php'),
    'student' => base_url('student_dashboard.php'),
    'parent' => base_url('parent_dashboard.php'),
    default => base_url('login.php'),
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> | Oakwood Boarding Institute</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
  <header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark container py-2">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(base_url('index.php')) ?>">
        <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Oakwood Logo" width="40" height="40" class="rounded-circle border border-warning border-opacity-50 bg-white p-1">
        <div class="d-flex flex-column lh-1">
          <span class="fw-bold brand-title">Oakwood Boarding</span>
          <small class="brand-tagline">Home Away From Home</small>
        </div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item">
            <a class="nav-link <?= $active_page === 'home' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $active_page === 'about' ? 'active' : '' ?>" href="<?= e(base_url('about.php')) ?>">About Hostel Life</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $active_page === 'mess' ? 'active' : '' ?>" href="<?= e(base_url('mess_menu.php')) ?>">Mess Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $active_page === 'admission' ? 'active' : '' ?>" href="<?= e(base_url('admission.php')) ?>">Admissions</a>
          </li>
          <?php if ($role): ?>
            <li class="nav-item ms-lg-2">
              <a class="btn btn-gold btn-sm px-3 fw-semibold" href="<?= e($dashboard_link) ?>">
                <i class="bi bi-speedometer2 me-1"></i><?= e(ucfirst($role)) ?> Portal
              </a>
            </li>
            <li class="nav-item ms-lg-1">
              <a class="btn btn-outline-light btn-sm px-3" href="<?= e(base_url('logout.php')) ?>">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item ms-lg-2">
              <a class="btn btn-gold btn-sm px-3 fw-semibold" href="<?= e(base_url('login.php')) ?>">
                <i class="bi bi-person-lock me-1"></i>Portal Login
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </nav>
    <?php if (!empty($_SESSION['user_name']) && !empty($_SESSION['role'])): ?>
      <div class="session-ribbon">
        <div class="container d-flex justify-content-between align-items-center small py-1">
          <span><i class="bi bi-person-check-fill text-warning me-1"></i>Signed in as <strong><?= e($user_name) ?></strong> (<?= e(ucfirst($role)) ?>)</span>
          <?php if (!empty($_SESSION['hostel_no'])): ?>
            <span><i class="bi bi-building me-1"></i><?= e($_SESSION['hostel_no']) ?><?= !empty($_SESSION['room_no']) ? ' — ' . e($_SESSION['room_no']) : '' ?></span>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </header>
  <main class="main-content">
