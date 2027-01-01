  </main>
  <footer class="site-footer mt-5 pt-5 pb-3">
    <div class="container">
      <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
        <div class="col-md-4">
          <div class="d-flex align-items-center gap-2 mb-2">
            <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Oakwood Logo" width="38" height="38" class="rounded-circle bg-white p-1">
            <h5 class="mb-0 text-warning fw-bold">Oakwood Boarding Institute</h5>
          </div>
          <p class="small text-light text-opacity-75 mb-2">
            Residential boarding school in the serene hills of Murree, nurturing 500+ students with discipline, academic excellence, and care.
          </p>
          <span class="badge bg-warning text-dark">Home Away From Home</span>
        </div>
        <div class="col-md-4">
          <h6 class="text-warning text-uppercase fw-semibold mb-3">Quick Links</h6>
          <ul class="list-unstyled small footer-links">
            <li><a href="<?= e(base_url('index.php')) ?>"><i class="bi bi-chevron-right me-1"></i>Home &amp; Daily Routine</a></li>
            <li><a href="<?= e(base_url('about.php')) ?>"><i class="bi bi-chevron-right me-1"></i>About Hostel Life</a></li>
            <li><a href="<?= e(base_url('mess_menu.php')) ?>"><i class="bi bi-chevron-right me-1"></i>Weekly Mess Menu</a></li>
            <li><a href="<?= e(base_url('admission.php')) ?>"><i class="bi bi-chevron-right me-1"></i>Online Admission Form</a></li>
            <li><a href="<?= e(base_url('login.php')) ?>"><i class="bi bi-chevron-right me-1"></i>Student / Parent / Warden Login</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h6 class="text-warning text-uppercase fw-semibold mb-3">Campus Contact</h6>
          <ul class="list-unstyled small text-light text-opacity-75 mb-0">
            <li class="mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Mall Road Campus, Murree, Punjab, Pakistan</li>
            <li class="mb-1"><i class="bi bi-telephone-fill text-warning me-2"></i>+92 51 3412090</li>
            <li class="mb-1"><i class="bi bi-envelope-fill text-warning me-2"></i>info@oakwood.edu.pk</li>
            <li><i class="bi bi-clock-fill text-warning me-2"></i>Visiting Hours: Sat–Sun, 10:00 AM – 4:00 PM</li>
          </ul>
        </div>
      </div>
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-light text-opacity-75">
        <p class="mb-1 mb-md-0">&copy; <?= date('Y') ?> Oakwood Boarding Institute, Murree. All rights reserved.</p>
        <p class="mb-0">Murree Campus &bull; Residential Boarding School</p>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>window.OAKWOOD_BASE = <?= json_encode(rtrim(base_url(''), '/')) ?>;</script>
  <script src="<?= e(base_url('assets/js/script.js')) ?>"></script>
</body>
</html>
