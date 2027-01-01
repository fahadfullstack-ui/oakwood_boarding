/**
 * Oakwood Boarding Institute Management System — Frontend JavaScript
 * Covers:
 *   Lab 06: DOM Room Availability Check, Live Character Counter (200), Today's Mess Menu via Date()
 *   Lab 07: Custom Roll No (OAK-YYYY-NNN) & Email Validation, Fees Calculator, LocalStorage Table
 *   Lab 13: AJAX Fetch API (No Page Reload) for Mess Menu & Parent Attendance
 *   Lab 14: REST API Fetch for Live Notice Board & Student Due Fees
 */

(function () {
  'use strict';

  const BASE = window.OAKWOOD_BASE || '';

  // Static fallback mess menu for Lab 06 Date() check (mirrors DB seed)
  const WEEKLY_MESS = {
    Sunday: { breakfast: 'Nihari, Kulcha, Lassi', lunch: 'Chicken Handi, Naan, Salad', dinner: 'Vegetable Fried Rice, Manchurian' },
    Monday: { breakfast: 'Paratha, Omelette, Chai', lunch: 'Chicken Karahi, Roti, Salad', dinner: 'Daal Chana, Jeera Rice, Raita' },
    Tuesday: { breakfast: 'Halwa Puri, Channay, Tea', lunch: 'Beef Pulao, Shami Kabab, Salad', dinner: 'Mix Sabzi, Fresh Roti, Custard' },
    Wednesday: { breakfast: 'Toast, Boiled Eggs, Jam, Milk', lunch: 'Chicken Biryani, Raita, Salad', dinner: 'Aloo Gosht, Tandoori Roti' },
    Thursday: { breakfast: 'Aloo Paratha, Yogurt, Chai', lunch: 'Daal Makhani, Rice, Kachumber', dinner: 'Chicken Qorma, Naan, Kheer' },
    Friday: { breakfast: 'French Toast, Honey, Tea', lunch: 'Special Mutanjan & Chicken Roast', dinner: 'Palak Paneer, Roti, Green Tea' },
    Saturday: { breakfast: 'Omelette, Bread, Cereal, Milk', lunch: 'Chana Pulao, Mint Raita', dinner: 'BBQ Tikka, Paratha, Cold Drink' }
  };

  // =========================================================================
  // LAB 06: Room Availability DOM Check (Admission Form)
  // =========================================================================
  const hostelRadios = document.querySelectorAll('input[name="hostel_preference"]');
  const roomStatusBox = document.getElementById('roomAvailabilityBox');

  function updateRoomAvailability() {
    if (!roomStatusBox) return;
    const selected = document.querySelector('input[name="hostel_preference"]:checked');
    if (!selected) return;

    if (selected.value === 'Hostel A') {
      roomStatusBox.className = 'alert alert-warning py-2 px-3 small mb-3';
      roomStatusBox.innerHTML = '<i class="bi bi-info-circle-fill me-1"></i><strong>Hostel A Availability:</strong> Room 101 — <strong>1 seat left</strong> (Room 102 is Full).';
    } else if (selected.value === 'Hostel B') {
      roomStatusBox.className = 'alert alert-success py-2 px-3 small mb-3';
      roomStatusBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i><strong>Hostel B Availability:</strong> Room 201 — <strong>2 seats left</strong> | Room 202 — <strong>1 seat left</strong>.';
    } else {
      roomStatusBox.className = 'alert alert-info py-2 px-3 small mb-3';
      roomStatusBox.innerHTML = '<i class="bi bi-building-check me-1"></i><strong>Hostel C Availability:</strong> Room 301 — <strong>4 seats left</strong>.';
    }
  }

  hostelRadios.forEach((radio) => radio.addEventListener('change', updateRoomAvailability));
  if (hostelRadios.length) updateRoomAvailability();

  // =========================================================================
  // LAB 06: Live Character Counter (max 200)
  // =========================================================================
  const whyTextarea = document.getElementById('whyJoin');
  const charCounter = document.getElementById('charCounter');

  if (whyTextarea && charCounter) {
    const maxLen = parseInt(whyTextarea.getAttribute('maxlength') || '200', 10);
    const updateCount = () => {
      const len = whyTextarea.value.length;
      charCounter.textContent = `${len} / ${maxLen} characters`;
      charCounter.classList.toggle('text-danger', len >= maxLen - 20);
      charCounter.classList.toggle('text-muted', len < maxLen - 20);
    };
    whyTextarea.addEventListener('input', updateCount);
    updateCount();
  }

  // =========================================================================
  // LAB 06: Check Today's Mess Menu using Date()
  // =========================================================================
  const todayMessBtn = document.getElementById('checkTodayMessBtn');
  const todayMessOutput = document.getElementById('todayMessOutput');

  if (todayMessBtn && todayMessOutput) {
    todayMessBtn.addEventListener('click', () => {
      const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
      const todayName = days[new Date().getDay()];
      const menu = WEEKLY_MESS[todayName];
      todayMessOutput.classList.remove('d-none');
      todayMessOutput.innerHTML = `
        <div class="d-flex align-items-center justify-content-between mb-1">
          <strong class="text-navy"><i class="bi bi-calendar-check me-1 text-warning"></i>Today's Menu (${todayName})</strong>
          <span class="badge bg-warning text-dark">Today</span>
        </div>
        <div class="row g-2 small mt-1">
          <div class="col-md-4"><strong>Breakfast:</strong> ${menu.breakfast}</div>
          <div class="col-md-4"><strong>Lunch:</strong> ${menu.lunch}</div>
          <div class="col-md-4"><strong>Dinner:</strong> ${menu.dinner}</div>
        </div>
      `;
    });
  }

  // =========================================================================
  // LAB 07: Fees Calculator (Class + Hostel + Mess)
  // =========================================================================
  const classSelect = document.getElementById('classApplying');
  const calcHostelType = document.getElementById('calcHostelType');
  const feeBreakdown = document.getElementById('feeBreakdown');

  const TUITION_BY_CLASS = {
    '5th': 12000,
    '6th': 13000,
    '7th': 14000,
    '8th': 15500,
    '9th': 17000,
    '10th': 18500
  };
  const HOSTEL_FEE = {
    'Hostel A': 9000,
    'Hostel B': 10000,
    'Hostel C': 12000
  };
  const MESS_FEE = 3000;

  function calculateFees() {
    if (!classSelect || !feeBreakdown) return;
    const cls = classSelect.value || '5th';
    const checkedRadio = document.querySelector('input[name="hostel_preference"]:checked');
    const hostel = (calcHostelType && calcHostelType.value) || (checkedRadio ? checkedRadio.value : 'Hostel A');

    const tuition = TUITION_BY_CLASS[cls] || 12000;
    const boarding = HOSTEL_FEE[hostel] || 9000;
    const total = tuition + boarding + MESS_FEE;

    feeBreakdown.innerHTML = `
      <div class="d-flex justify-content-between small"><span>Tuition Fee (${cls}):</span><strong>Rs. ${tuition.toLocaleString()}</strong></div>
      <div class="d-flex justify-content-between small"><span>Hostel Fee (${hostel}):</span><strong>Rs. ${boarding.toLocaleString()}</strong></div>
      <div class="d-flex justify-content-between small"><span>Mess Fee (Standard):</span><strong>Rs. ${MESS_FEE.toLocaleString()}</strong></div>
      <hr class="my-2">
      <div class="d-flex justify-content-between fw-bold text-primary"><span>Total Monthly Fee:</span><span>Rs. ${total.toLocaleString()}</span></div>
    `;
  }

  if (classSelect) classSelect.addEventListener('change', calculateFees);
  if (calcHostelType) calcHostelType.addEventListener('change', calculateFees);
  hostelRadios.forEach((radio) => radio.addEventListener('change', calculateFees));
  calculateFees();

  // =========================================================================
  // LAB 07: Custom JS Validation + LocalStorage Saved Admissions Table
  // =========================================================================
  const admissionForm = document.getElementById('admissionForm');
  const localTableBody = document.getElementById('localAdmissionsBody');
  const clearLocalBtn = document.getElementById('clearLocalBtn');
  const STORAGE_KEY = 'oakwood_admissions';

  function getSavedAdmissions() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
    } catch {
      return [];
    }
  }

  function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
  }

  function renderLocalAdmissions() {
    if (!localTableBody) return;
    const records = getSavedAdmissions();
    if (!records.length) {
      localTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted small py-3">No recent applications saved on this device yet.</td></tr>';
      return;
    }
    localTableBody.innerHTML = records.map((r, i) => `
      <tr>
        <td>${i + 1}</td>
        <td><span class="badge bg-dark">${escapeHtml(r.rollNo)}</span></td>
        <td>${escapeHtml(r.studentName)}</td>
        <td>${escapeHtml(r.classApplying)}</td>
        <td>${escapeHtml(r.hostel)}</td>
        <td class="small">${escapeHtml(r.parentEmail)}</td>
      </tr>
    `).join('');
  }

  if (admissionForm) {
    admissionForm.addEventListener('submit', (e) => {
      const rollInput = document.getElementById('rollNo');
      const emailInput = document.getElementById('parentEmail');
      const nameInput = document.getElementById('studentName');
      const errBox = document.getElementById('jsValidationError');
      if (errBox) errBox.classList.add('d-none');

      const rollVal = rollInput ? rollInput.value.trim().toUpperCase() : '';
      const emailVal = emailInput ? emailInput.value.trim() : '';
      const rollPattern = /^OAK-\d{4}-\d{3}$/;
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (rollInput && !rollPattern.test(rollVal)) {
        e.preventDefault();
        if (errBox) {
          errBox.textContent = 'Invalid Roll No format. Please use OAK-2026-001 (e.g., OAK-2023-001).';
          errBox.classList.remove('d-none');
        }
        rollInput.focus();
        return;
      }

      if (emailInput && !emailPattern.test(emailVal)) {
        e.preventDefault();
        if (errBox) {
          errBox.textContent = 'Please enter a valid Parent Email address.';
          errBox.classList.remove('d-none');
        }
        emailInput.focus();
        return;
      }

      // Save to LocalStorage before allowing PHP POST submission
      const checkedHostel = document.querySelector('input[name="hostel_preference"]:checked');
      const records = getSavedAdmissions();
      records.push({
        rollNo: rollVal,
        studentName: nameInput ? nameInput.value.trim() : '',
        classApplying: classSelect ? classSelect.value : '',
        hostel: checkedHostel ? checkedHostel.value : 'Hostel A',
        parentEmail: emailVal,
        savedAt: new Date().toLocaleDateString()
      });
      localStorage.setItem(STORAGE_KEY, JSON.stringify(records));
      renderLocalAdmissions();
    });
  }

  if (clearLocalBtn) {
    clearLocalBtn.addEventListener('click', () => {
      localStorage.removeItem(STORAGE_KEY);
      renderLocalAdmissions();
    });
  }

  renderLocalAdmissions();

  // =========================================================================
  // LAB 13: AJAX Mess Menu Fetch (No Page Reload)
  // =========================================================================
  const ajaxDaySelect = document.getElementById('ajaxMessDay');
  const ajaxMessResult = document.getElementById('ajaxMessResult');

  if (ajaxDaySelect && ajaxMessResult) {
    const loadMessByDay = async (day) => {
      ajaxMessResult.innerHTML = '<div class="text-muted small"><span class="spinner-border spinner-border-sm me-1"></span>Loading menu...</div>';
      try {
        const res = await fetch(`${BASE}/api/get_mess.php?day=${encodeURIComponent(day)}`);
        const data = await res.json();
        if (!data.success) {
          ajaxMessResult.innerHTML = `<div class="alert alert-warning mb-0 small">${escapeHtml(data.message)}</div>`;
          return;
        }
        ajaxMessResult.innerHTML = `
          <div class="row g-3 mt-1">
            <div class="col-md-4"><div class="p-3 rounded bg-light border"><div class="mess-meal-label">Breakfast</div><div class="fw-semibold">${escapeHtml(data.menu.breakfast)}</div></div></div>
            <div class="col-md-4"><div class="p-3 rounded bg-light border"><div class="mess-meal-label">Lunch</div><div class="fw-semibold">${escapeHtml(data.menu.lunch)}</div></div></div>
            <div class="col-md-4"><div class="p-3 rounded bg-light border"><div class="mess-meal-label">Dinner</div><div class="fw-semibold">${escapeHtml(data.menu.dinner)}</div></div></div>
          </div>
        `;
      } catch {
        ajaxMessResult.innerHTML = '<div class="alert alert-danger mb-0 small">Unable to fetch mess menu right now.</div>';
      }
    };
    ajaxDaySelect.addEventListener('change', (e) => loadMessByDay(e.target.value));
    loadMessByDay(ajaxDaySelect.value);
  }

  // =========================================================================
  // LAB 14: Live Notice Board Fetch from REST API
  // =========================================================================
  const noticeBoard = document.getElementById('liveNoticeBoard');
  if (noticeBoard) {
    fetch(`${BASE}/api/get_notices.php`)
      .then((res) => res.json())
      .then((data) => {
        if (!data.success || !data.notices.length) {
          noticeBoard.innerHTML = '<p class="text-muted small mb-0">No active notices at the moment.</p>';
          return;
        }
        noticeBoard.innerHTML = data.notices.map((n) => {
          const badgeClass = {
            Mess: 'badge-soft-gold',
            Fees: 'badge-soft-danger',
            Hostel: 'badge-soft-navy',
            Academic: 'badge-soft-success'
          }[n.category] || 'badge-soft-navy';
          return `
            <div class="notice-card mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold mb-0">${escapeHtml(n.title)}</h6>
                <span class="badge rounded-pill ${badgeClass}">${escapeHtml(n.category)}</span>
              </div>
              <p class="small text-muted mb-0">${escapeHtml(n.message)}</p>
            </div>
          `;
        }).join('');
      })
      .catch(() => {
        noticeBoard.innerHTML = '<p class="text-danger small mb-0">Unable to load notices right now.</p>';
      });
  }

  // =========================================================================
  // LAB 13 & 14: Parent Portal AJAX Attendance & Fees Loader
  // =========================================================================
  const parentChildSelect = document.getElementById('parentChildSelect');
  const parentAttendanceBox = document.getElementById('parentAttendanceResult');
  const parentFeesBox = document.getElementById('parentFeesResult');

  if (parentChildSelect && parentAttendanceBox) {
    const loadChildData = async (studentId) => {
      parentAttendanceBox.innerHTML = '<div class="text-muted small py-2"><span class="spinner-border spinner-border-sm me-1"></span>Loading attendance...</div>';
      if (parentFeesBox) {
        parentFeesBox.innerHTML = '<div class="text-muted small py-2"><span class="spinner-border spinner-border-sm me-1"></span>Fetching fee status...</div>';
      }

      try {
        const attRes = await fetch(`${BASE}/api/get_attendance.php?student_id=${encodeURIComponent(studentId)}`);
        const attData = await attRes.json();
        if (attData.success && attData.records.length) {
          const rows = attData.records.map((r) => {
            const cls = r.status === 'Present' ? 'bg-success' : (r.status === 'Absent' ? 'bg-danger' : 'bg-warning text-dark');
            return `<tr><td>${escapeHtml(r.attendance_date)}</td><td><span class="badge ${cls}">${escapeHtml(r.status)}</span></td></tr>`;
          }).join('');
          parentAttendanceBox.innerHTML = `
            <div class="d-flex gap-3 small mb-2">
              <span class="badge bg-success-subtle text-success border border-success-subtle">Present: ${attData.summary.present}</span>
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Absent: ${attData.summary.absent}</span>
              <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Leave: ${attData.summary.leave}</span>
            </div>
            <div class="table-responsive">
              <table class="table table-sm table-striped align-middle mb-0">
                <thead><tr><th>Date</th><th>Status</th></tr></thead>
                <tbody>${rows}</tbody>
              </table>
            </div>
          `;
        } else {
          parentAttendanceBox.innerHTML = '<p class="text-muted small mb-0">No attendance records found for this student.</p>';
        }
      } catch {
        parentAttendanceBox.innerHTML = '<div class="alert alert-danger small mb-0">Error loading attendance.</div>';
      }

      if (parentFeesBox) {
        try {
          const feeRes = await fetch(`${BASE}/api/get_fees.php?student_id=${encodeURIComponent(studentId)}`);
          const feeData = await feeRes.json();
          if (feeData.success && feeData.fees.length) {
            const rows = feeData.fees.map((f) => {
              const cls = f.status === 'Paid' ? 'bg-success' : (f.status === 'Overdue' ? 'bg-danger' : 'bg-warning text-dark');
              return `<tr><td>${escapeHtml(f.month)}</td><td>Rs. ${Number(f.amount).toLocaleString()}</td><td>${escapeHtml(f.due_date)}</td><td><span class="badge ${cls}">${escapeHtml(f.status)}</span></td></tr>`;
            }).join('');
            parentFeesBox.innerHTML = `
              <div class="mb-2 small"><strong>Total Due Balance:</strong> <span class="text-danger fw-bold">Rs. ${Number(feeData.total_due).toLocaleString()}</span></div>
              <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                  <thead><tr><th>Month</th><th>Amount</th><th>Due Date</th><th>Status</th></tr></thead>
                  <tbody>${rows}</tbody>
                </table>
              </div>
            `;
          } else {
            parentFeesBox.innerHTML = '<p class="text-muted small mb-0">No fee challans found.</p>';
          }
        } catch {
          parentFeesBox.innerHTML = '<div class="alert alert-danger small mb-0">Error loading fees.</div>';
        }
      }
    };

    parentChildSelect.addEventListener('change', (e) => loadChildData(e.target.value));
    loadChildData(parentChildSelect.value);
  }
})();
