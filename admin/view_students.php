<?php
$page_title = 'View Students';
$active_page = 'admin';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_login(['warden']);

$students = $conn->query('SELECT * FROM students ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="mb-1">All Registered Students</h1>
    <p class="mb-0">Directory of all enrolled boarders with hostel and room assignments.</p>
  </div>
</section>

<?php $admin_tab = 'students'; require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="table-responsive rounded-4 border shadow-sm overflow-hidden bg-white">
    <table class="table table-hover table-oakwood align-middle mb-0">
      <thead>
        <tr>
          <th style="width:6%;">ID</th>
          <th style="width:15%;">Roll No</th>
          <th style="width:17%;">Student Name</th>
          <th style="width:9%;">Class</th>
          <th style="width:12%;">Hostel</th>
          <th style="width:13%;">Room No</th>
          <th style="width:28%;">Parent Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td class="text-muted"><?= (int) $s['id'] ?></td>
            <td class="text-nowrap"><span class="badge badge-soft-navy rounded-pill px-3 py-1"><?= e($s['roll_no']) ?></span></td>
            <td class="fw-semibold text-nowrap"><?= e($s['name']) ?></td>
            <td class="text-nowrap"><?= e($s['class']) ?></td>
            <td class="text-nowrap"><?= e($s['hostel_no']) ?></td>
            <td class="text-nowrap"><span class="badge badge-soft-gold rounded-pill px-3 py-1"><?= e($s['room_no'] ?: 'Pending') ?></span></td>
            <td class="small text-muted text-nowrap"><?= e($s['parent_email']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php require_once __DIR__ . '/../includes/admin_sidebar_end.php'; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
