# Oakwood Boarding Institute Management System — Complete Project Plan

> **Purpose:** Yeh document main assignment requirements (`docs/Web technologies assinment project.md`), AI-generated reference file (`docs/(LAB MANUAL)--(Web Technologies) Ai generated.md`), aur client ki exact demands ko ek jagah clearly organize karta hai taake development, documentation, screenshots aur final submission bilkul smooth aur best presentable ho.

---

## 1. Strategic Decision: Kaunsi File Follow Karni Hai?

- **Primary Source (Follow This):**
  - `docs/Web technologies assinment project.md` (Main Project Requirements)
  - Client ki explicit instructions (live working portal, live code & output screenshots, ER diagram, working links, final submission checklist)
- **Secondary Reference Only (Format & Viva):**
  - `docs/(LAB MANUAL)--(Web Technologies) Ai generated.md` — isko sirf **structure, step style, aur Viva Q&A format** ke liye reference karein, iske disconnected code snippets ko blindly copy **nahi** karna.

### AI-Generated File Mein Maujood Issues (Jinhe Avoid Karna Hai)
1. **Disconnected Folders:** Har lab ko alag folder (`Lab04`, `Lab05`, `Lab08`, `Lab09`, `boarding_hostel`, `Oakwood_Project`) mein banaya gaya hai — client ko **ek unified working portal** chahiye.
2. **Database Name Mismatch:** Lab 09 mein `oakwood_boarding` aur Lab 10/12 mein `boarding_hostel` use hua hai.
3. **Missing Real Code & Screenshots:** `.md` file mein code sirf headings tak hain, aur `.docx` mein static AI-generated screenshots hain — client ko **real live code + browser output screenshots** chahiye.
4. **Minor Bugs:** Jaise Lab 02 ke phone regex mein extra space (`^03[0-9]{9} $`) aur Lab 05 mein placeholder image URLs.

---

## 2. Project Overview

| Detail | Value |
| --- | --- |
| **University** | Government College Women University, Faisalabad (GCWUF) |
| **Class / Semester** | BS IT - 5th Semester |
| **Subject** | Web Technologies - Lab Manual (Project-Based) |
| **Class Instructor** | Malaika Faryad |
| **Project Title** | Oakwood Boarding Institute Management System |
| **Scenario** | Murree residential boarding school (500+ students) — Wardens, Teachers, Students aur Parents ke liye complete web portal |
| **Theme Colors** | Navy Blue (`#0b1f3a`) & Gold (`#d4af37`) |
| **Font** | Google Fonts — `Poppins` |
| **Tech Stack** | HTML5, CSS3 (Flexbox, Grid), Bootstrap 5, JavaScript (DOM, Validation, LocalStorage, Fetch/AJAX), PHP 8+, MySQL |
| **Tools** | VS Code, WAMP / XAMPP (Apache, MySQL, PHP), Chrome Browser, Git & GitHub |

---

## 3. Exact Deliverables (Client ko Kya Kya Dena Hai)

### Deliverable 1: Complete Working Website (Unified Portal)
Ek hi cohesive website jismein clickable buttons, fillable forms, database connectivity, aur role-based dashboards **real-time kaam karein**:
- **Public Portal:** Home, About Hostel Life, Weekly Mess Menu, Boarding Admission Form (HTML5 + JS + LocalStorage + Fees Calculator + PHP/MySQL save), Notice Board (API se live fetch).
- **3-Way Login System (+ Teacher upload support):** `login.php` with role selection (Student, Parent, Warden) aur session protection (`auth_check.php`).
- **Warden Admin Panel:** Dashboard stats, Room CREATE + student allocate (`Room Full` check jab `occupied == capacity`), View all students, Update room allocation, Delete student.
- **Teacher Module:** PDF-only homework upload (`< 2MB`, `multipart/form-data`).
- **Student Dashboard:** Timetable, view homework list, submit homework PDF (`/homework_submissions/` + `submissions` table), room & fee status.
- **Parent Dashboard:** Select child → **AJAX (`fetch()`)** se attendance bina page reload ke, due fees (`api/get_fees.php`), aur live notices (`api/get_notices.php`).
- **Security:** Prepared Statements (SQL Injection protection), `htmlspecialchars()` (XSS protection), `password_hash()` / `password_verify()`, strict PDF upload validation.
- **Database File:** `oakwood_boarding.sql` with clean schema + pre-loaded realistic demo data.

### Deliverable 2: Lab Manual Document (DOCX / PDF)
- Cover page (GCWUF, BS IT 5th Sem, Instructor, Project Title)
- **Live Website Link** & **GitHub Repository Link** (clickable & working)
- **Har Lab (LAB 01 se LAB 16 tak):**
  - Objective & Tasks
  - Step-by-step instructions
  - **Live Code Screenshots** (actual working project files ke screenshots)
  - **Live Resulting Screenshots** (actual browser output — desktop & mobile jahan required ho)
  - **Viva Questions & Answers**
- **ER Diagram** (high-resolution, clear relationships)
- **Final Submission Checklist** (clearly formatted & checked)

### Deliverable 3: 5-Page Project Report
Assignment ke end mein required:
1. **Introduction** (Why boarding institute needs a web portal)
2. **ER Diagram**
3. **Tools Used**
4. **Key Screenshots** (Room Allocation, Mess Menu, Parent Portal, Fees)
5. **Future Improvements** (e.g., Mobile App for Parents, SMS/WhatsApp alerts, Online Fee Payment)

### Deliverable 4: GitHub Repository & Live Deployment
- Clean GitHub repo with well-documented `README.md` (Features: Hostel Allocation, Mess Menu, Parent Portal, Fees Tracking + setup guide + demo login credentials).
- Live working URL (Hosting note: **InfinityFree** recommended hai kyunke **Vercel PHP+MySQL natively support nahi karta** aur **000webhost band ho chuka hai**).

---

## 4. Recommended Folder Structure

```text
labmanual/
├── index.php                  # Home (Bootstrap 5, Carousel, Alerts, Routine, Room Cards, Live Notice Board)
├── about.php                  # About Hostel Life + Responsive Flexbox Facility Cards
├── mess_menu.php              # Weekly Mess Menu (7-col CSS Grid) + AJAX Day Selector + Date() Button
├── admission.php              # Admission Form (HTML5 + JS DOM/Validation + Fees Calc + LocalStorage + PHP POST)
├── login.php                  # 3-Way Login (Student, Parent, Warden) + Teacher option
├── logout.php                 # session_destroy() + redirect to login.php
├── info.php                   # Lab 08 phpinfo() demo
├── student_dashboard.php      # Student Portal (Protected by session)
├── parent_dashboard.php       # Parent Portal (Protected by session + AJAX Attendance & Fees)
├── oakwood_boarding.sql       # Complete database schema + sample data
├── README.md                  # GitHub documentation & demo credentials
├── PROJECT_PLAN.md            # This planning file
│
├── assets/
│   ├── css/style.css          # Navy Blue & Gold theme, Box Model, Flexbox, Grid, Media Queries
│   ├── js/script.js           # DOM room check, char counter, Date() mess, Roll No validation, Fees Calc, LocalStorage, AJAX
│   ├── images/                # Local logo, hostel, classroom, playground images (no broken links)
│   └── media/                 # Boarding school video (or safe fallback)
│
├── includes/
│   ├── db.php                 # PDO / MySQLi database connection (easy localhost/live switch)
│   ├── auth_check.php         # Session & role protection middleware
│   ├── header.php             # Reusable navigation & header
│   └── footer.php             # Reusable footer
│
├── admin/                     # Warden Admin Panel
│   ├── index.php              # Warden dashboard stats & overview
│   ├── rooms.php              # CREATE room + assign student + Room Full logic
│   ├── view_students.php      # READ all students with hostel & room no
│   └── update_delete.php      # UPDATE room allocation & DELETE student
│
├── teacher/
│   └── upload.php             # Upload homework PDF (enctype="multipart/form-data", < 2MB)
│
├── student/
│   ├── list.php               # View uploaded homework list
│   └── submit.php             # Submit homework PDF -> /homework_submissions/
│
├── api/                       # JSON / AJAX Endpoints
│   ├── get_mess.php           # Returns mess menu for selected day (JSON)
│   ├── get_attendance.php     # Returns child attendance for Parent Portal (JSON)
│   ├── get_notices.php        # Returns hostel/mess/academic notices (JSON)
│   └── get_fees.php           # Returns due fees for a student (JSON)
│
├── homework/                  # Teacher uploaded homework PDFs
├── homework_submissions/      # Student submitted homework PDFs
└── docs/                      # Existing assignment files + generated ER diagram & reports
```

---

## 5. Database Schema (`oakwood_boarding.sql`)

Single unified database: **`oakwood_boarding`**

1. `hostels` (`id`, `hostel_name`, `warden_name`, `description`)
2. `rooms` (`id`, `hostel_id` FK, `room_no`, `capacity`, `occupied`, `facilities`)
3. `students` (`id`, `name`, `age`, `class`, `previous_school`, `roll_no`, `hostel_no`, `room_no`, `medical_history`, `parent_email`, `password_hash`, `created_at`)
4. `parents` (`id`, `student_id` FK, `parent_name`, `email`, `phone`, `password_hash`)
5. `wardens` / `users` (`id`, `name`, `email`, `password_hash`, `role` ENUM `'warden','teacher'`)
6. `fees` (`id`, `student_id` FK, `month`, `amount`, `status`, `due_date`)
7. `mess_menu` (`id`, `day`, `breakfast`, `lunch`, `dinner`)
8. `homework` (`id`, `title`, `subject`, `class`, `file_path`, `uploaded_by`, `created_at`)
9. `submissions` (`id`, `homework_id` FK, `student_id` FK, `file_path`, `submitted_at`)
10. `attendance` (`id`, `student_id` FK, `date`, `status` ENUM `'Present','Absent','Leave'`)
11. `notices` (`id`, `title`, `category`, `message`, `created_at`)

---

## 6. Lab-by-Lab Coverage Map (Labs 01 – 16)

| Lab | Topic | Main Project File(s) | Key Viva Topics |
| --- | --- | --- | --- |
| **LAB 01** | HTML5 Structure & Semantic Tags | `index.php`, `about.php`, `admission.php`, `header.php`, `footer.php` | `div` vs semantic tags, What is HTML5? |
| **LAB 02** | HTML5 Forms & Media | `admission.php` (age 8–18, phone regex, radio, textarea, video, Murree map) | — |
| **LAB 03** | CSS3 Fundamentals & Box Model | `assets/css/style.css`, Room Cards on `index.php` | — |
| **LAB 04** | Flexbox, Grid & Responsive Design | `mess_menu.php` (7-col → 1-col), `about.php` (Flexbox cards) | Flexbox vs Grid |
| **LAB 05** | Bootstrap 5 UI | `index.php` (Navbar, Carousel, Cards, Alerts), `login.php` | — |
| **LAB 06** | JS Basics — DOM & Events | `assets/js/script.js` (Room A seat check, 200-char counter, `Date()` mess btn) | — |
| **LAB 07** | JS Advanced — Validation & LocalStorage | `assets/js/script.js` (`OAK-2023-001` regex, Fees Calc, LocalStorage table) | LocalStorage vs SessionStorage |
| **LAB 08** | Intro to PHP & XAMPP/WAMP | `info.php`, `includes/header.php`, `includes/footer.php`, `admission.php` POST | — |
| **LAB 09** | PHP + MySQL Connectivity | `oakwood_boarding.sql`, `includes/db.php`, `admission.php` DB insert | — |
| **LAB 10** | CRUD — Warden Admin Panel | `admin/rooms.php`, `admin/view_students.php`, `admin/update_delete.php` | — |
| **LAB 11** | Sessions & 3-Way Auth | `login.php`, `logout.php`, `includes/auth_check.php`, Dashboards | 3 roles with Session; Session vs Cookie vs LocalStorage |
| **LAB 12** | File Upload & Homework | `teacher/upload.php`, `student/list.php`, `student/submit.php` | — |
| **LAB 13** | AJAX & JSON (No Reload) | `parent_dashboard.php`, `mess_menu.php`, `api/get_attendance.php`, `api/get_mess.php` | What is AJAX & why use it for Parent Portal? |
| **LAB 14** | REST API & Final Integration | `api/get_notices.php`, `api/get_fees.php`, `index.php` Notice Board | — |
| **LAB 15 & 16** | Security & Deployment | Prepared statements, `htmlspecialchars()`, `password_hash()`, GitHub, Hosting | 5-min Group Demo (Warden, Student, Parent roleplay) |

---

## 7. Implementation Roadmap (Step-by-Step)

1. **Step 1 — Database & Core Setup:** Create `oakwood_boarding.sql` (schema + realistic sample data) and `includes/` (`db.php`, `auth_check.php`, `header.php`, `footer.php`).
2. **Step 2 — Public Frontend (Labs 01–07):** Build `style.css`, `script.js`, local visual assets, `index.php`, `about.php`, `mess_menu.php`, `admission.php`.
3. **Step 3 — Backend, Dashboards & APIs (Labs 08–15):** Build `login.php`, `logout.php`, `admin/*`, `teacher/upload.php`, `student/*`, `student_dashboard.php`, `parent_dashboard.php`, and `api/*`.
4. **Step 4 — Local Testing & Live Screenshots:** Test all flows on WAMP (`http://localhost/labmanual/`) and capture clean **Code Screenshots** + **Live Output Screenshots** for Labs 01–16.
5. **Step 5 — Final Docs & Delivery Package:** Generate high-res **ER Diagram**, `README.md`, **Complete Lab Manual**, **5-Page Project Report**, and verify Final Submission Checklist.

---

## 8. Final Submission Checklist

- [ ] Working Website (tested locally on WAMP/XAMPP)
- [ ] GitHub Repository Link (with `README.md`)
- [ ] Live Hosted Website Link (InfinityFree / PHP+MySQL hosting)
- [ ] Database SQL file (`oakwood_boarding.sql`)
- [ ] ER Diagram (all tables & foreign key relationships)
- [ ] Lab Manual with live Code Screenshots + live Resulting Screenshots + Viva Q&A (Labs 01–16)
- [ ] 5-Page Project Report (Intro, ER Diagram, Tools Used, Screenshots, Future Improvements)
- [ ] Soft copy ready for USB submission (individual report per student)

---

## 9. Pending Details (Client se Confirm Karna Hai)

- [ ] Student Name(s) / Roll No(s) / Group Members (report aur lab manual cover ke liye)
- [ ] Live hosting account / GitHub repo URL (deploy hone ke baad links document mein add karne ke liye)
