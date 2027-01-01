<?php
$admin_tab = $admin_tab ?? 'overview';
$is_warden = (($_SESSION['role'] ?? '') === 'warden');
$sidebar_items = $is_warden
    ? [
        ['key' => 'overview',   'label' => 'Overview',           'icon' => 'bi-grid-1x2',         'href' => 'admin/index.php'],
        ['key' => 'rooms',      'label' => 'Rooms & Allocation', 'icon' => 'bi-door-open',        'href' => 'admin/rooms.php'],
        ['key' => 'students',   'label' => 'Students',           'icon' => 'bi-people',           'href' => 'admin/view_students.php'],
        ['key' => 'manage',     'label' => 'Update / Remove',    'icon' => 'bi-pencil-square',    'href' => 'admin/update_delete.php'],
        ['key' => 'notices',    'label' => 'Campus Notices',     'icon' => 'bi-megaphone',        'href' => 'admin/notices.php'],
        ['key' => 'staff',      'label' => 'Staff & Teachers',   'icon' => 'bi-person-badge',     'href' => 'admin/staff.php'],
        ['key' => 'attendance', 'label' => 'Attendance',         'icon' => 'bi-calendar-check',   'href' => 'admin/attendance.php'],
        ['key' => 'homework',   'label' => 'Submissions',        'icon' => 'bi-inbox',            'href' => 'teacher/upload.php'],
    ]
    : [
        ['key' => 'homework',   'label' => 'Homework & PDFs',    'icon' => 'bi-journal-arrow-up', 'href' => 'teacher/upload.php'],
        ['key' => 'attendance', 'label' => 'Attendance',         'icon' => 'bi-calendar-check',   'href' => 'admin/attendance.php'],
    ];
?>
<div class="container-fluid px-3 px-lg-4 px-xl-5 py-4">
  <div class="portal-layout">
    <aside class="portal-layout-aside">
      <nav class="portal-sidebar" aria-label="Panel navigation">
        <div class="portal-sidebar-title d-none d-lg-block">
          <?= $is_warden ? 'Warden Panel' : 'Faculty Panel' ?>
        </div>
        <ul class="portal-sidebar-nav list-unstyled mb-0">
          <?php foreach ($sidebar_items as $item): ?>
            <li>
              <a href="<?= e(base_url($item['href'])) ?>"
                 class="portal-sidebar-link <?= $admin_tab === $item['key'] ? 'active' : '' ?>">
                <i class="bi <?= e($item['icon']) ?>"></i>
                <span><?= e($item['label']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </aside>
    <div class="portal-layout-main">
