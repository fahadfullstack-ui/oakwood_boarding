<?php
$page_title = 'About Hostel Life';
$active_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="fw-bold mb-1">About Hostel Life at Oakwood</h1>
    <p class="mb-0 text-light text-opacity-75">A structured, safe, and inspiring residential environment nestled in Murree's pine hills.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4 align-items-center mb-5">
    <div class="col-lg-6">
      <img src="<?= e(base_url('assets/images/hostel.jpg')) ?>" alt="Oakwood Residential Wing" class="img-fluid rounded-4 shadow">
    </div>
    <div class="col-lg-6">
      <h2 class="section-heading">Why Families Trust Oakwood</h2>
      <p>Established as a premier residential boarding institute in Murree, Oakwood hosts over <strong>500+ students</strong> from across Pakistan. Because parents live far away, our digital portal bridges the gap with real-time updates on attendance, fees, homework, and hostel allocation.</p>
      <ul class="list-unstyled mt-3">
        <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>24/7 experienced wardens &amp; medical nurse on campus</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Heated dormitories tailored for Murree's winter climate</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Supervised evening prep sessions &amp; digital homework portal</li>
        <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Transparent parent portal with live attendance and fee tracking</li>
      </ul>
    </div>
  </div>

  <!-- LAB 04: Responsive Hostel Facility Cards with Flexbox -->
  <h2 class="section-heading">Campus &amp; Hostel Facilities</h2>
  <div class="facility-flex">
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-house-heart-fill"></i></div>
      <h5 class="fw-bold">Comfortable Dormitories</h5>
      <p class="small text-muted mb-0">Furnished rooms with individual beds, cupboards, study tables, and central heating for restful living.</p>
    </article>
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-cup-hot-fill"></i></div>
      <h5 class="fw-bold">Hygienic Dining Hall</h5>
      <p class="small text-muted mb-0">Nutritious 7-day rotating mess menu supervised by our nutrition committee with fresh seasonal meals.</p>
    </article>
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-laptop"></i></div>
      <h5 class="fw-bold">Digital Study &amp; Labs</h5>
      <p class="small text-muted mb-0">Computer and science labs, library lounge, and online homework portal for Classes 5th to 10th.</p>
    </article>
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-heart-pulse-fill"></i></div>
      <h5 class="fw-bold">Medical Infirmary</h5>
      <p class="small text-muted mb-0">On-call doctor, qualified nurse, and recorded student medical history for proactive campus care.</p>
    </article>
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-dribbble"></i></div>
      <h5 class="fw-bold">Sports &amp; Recreation</h5>
      <p class="small text-muted mb-0">Dedicated cricket, football, badminton courts, and indoor table tennis to build teamwork and fitness.</p>
    </article>
    <article class="facility-card">
      <div class="facility-icon"><i class="bi bi-shield-check"></i></div>
      <h5 class="fw-bold">Security &amp; CCTV</h5>
      <p class="small text-muted mb-0">Gated campus perimeter, visitor logs, nightly roll calls, and 24/7 hostel security staff.</p>
    </article>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
