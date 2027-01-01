# Final Submission Checklist — Oakwood Boarding Institute

**University:** Government College Women University, Faisalabad (GCWUF)  
**Program / Semester:** BS IT — 5th Semester  
**Subject:** Web Technologies — Lab Manual (Project-Based)  
**Class Instructor:** Malaika Faryad  
**Project Title:** Oakwood Boarding Institute Management System  

---

## Verified Project Links

| Item | Link |
| --- | --- |
| **Live Hosted Website** | https://oakwood-boarding.infinityfree.me/ |
| **GitHub Repository** | https://github.com/fahadfullstack-ui/oakwood_boarding |
| **Database SQL File** | [`../oakwood_boarding.sql`](../oakwood_boarding.sql) |
| **ER Diagram (Mermaid)** | [`ER_DIAGRAM.md`](ER_DIAGRAM.md) |
| **Complete Lab Manual (Labs 01–16)** | [`LAB_MANUAL.html`](LAB_MANUAL.html) *(Open in Chrome → Ctrl+P → Save as PDF)* |
| **5-Page Project Report** | [`PROJECT_REPORT_5_PAGES.html`](PROJECT_REPORT_5_PAGES.html) *(Open in Chrome → Ctrl+P → Save as PDF)* |

---

## Final Submission Checklist

- [x] **1. GitHub Repository Link** — https://github.com/fahadfullstack-ui/oakwood_boarding
- [x] **2. Live Hosted Website Link** — https://oakwood-boarding.infinityfree.me/
- [x] **3. Database SQL File** — `oakwood_boarding.sql` (11 normalized tables + realistic demo data, shared-hosting compatible)
- [x] **4. ER Diagram** — Included in `ER_DIAGRAM.md`, `LAB_MANUAL.html`, and `PROJECT_REPORT_5_PAGES.html`
- [x] **5. 5-Page Project Report** — Introduction, ER Diagram, Tools Used, Key Screenshots/Modules, Future Improvements (`docs/PROJECT_REPORT_5_PAGES.html`)
- [x] **6. Complete Lab Manual (Labs 01–16)** — Objectives, steps, actual code blocks, live screenshot slots, Viva Q&A (`docs/LAB_MANUAL.html`)
- [x] **7. Security Checklist** — Prepared Statements (SQLi), `htmlspecialchars()` (XSS), `password_hash()` (bcrypt), PDF-only `<2MB` upload validation, Session role protection
- [ ] **8. Individual Student Name / Roll No** — Add student details before printing/exporting PDF for final USB submission

---

## Demo Login Credentials (For Viva & Demo)

Password for all pre-seeded accounts: **`oakwood123`**

| Role | Email / Roll No | Dashboard URL |
| --- | --- | --- |
| **Warden (Admin)** | `warden@oakwood.edu.pk` | `/admin/index.php` |
| **Teacher (Faculty)** | `teacher@oakwood.edu.pk` | `/teacher/upload.php` |
| **Parent** | `parent@oakwood.edu.pk` | `/parent_dashboard.php` |
| **Student** | `OAK-2026-001` *(or parent email)* | `/student_dashboard.php` |

---

## 5-Minute Viva Demo Flow (Roleplay)

1. **Warden Role (`warden@oakwood.edu.pk`):** Open `admin/rooms.php` → show **Room 102 Full** disabled state → create/allocate a room → open `admin/notices.php` to publish a live notice → open `admin/staff.php` to show adding a teacher.
2. **Teacher Role (`teacher@oakwood.edu.pk`):** Open `teacher/upload.php` → upload a PDF assignment (`< 2MB`) and point to the **Student Submissions** table below.
3. **Student Role (`OAK-2026-001`):** Open `student_dashboard.php` → view timetable & fee status → download homework (`student/list.php`) → submit a PDF (`student/submit.php`).
4. **Parent Role (`parent@oakwood.edu.pk`):** Open `parent_dashboard.php` → select child → show **live attendance & due fees loading without page reload**.
5. **Public Portal:** Show `index.php` live Notice Board, `mess_menu.php` 7-column responsive grid (resize browser to show 1-column mobile layout), and `admission.php` live Fees Calculator + Roll No validation.
