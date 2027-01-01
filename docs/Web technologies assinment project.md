**GOVERNMENT COLLEGE WOMEN UNIVERSITY, FAISALABAD**

 **BS IT \- 5th Semester			Class Instructor: Malaika Faryad**

 **Subject: Web Technologies \- Lab Manual (Project-Based)**

**Submission: Before Practical exams** 

**Main Project : "Oakwood Boarding Institute Management System"**

**Scenario:** Oakwood Boarding Institute is a residential boarding school in Murree with 500+ students living on campus. Parents live far away. The institute needs a web portal where Wardens can manage hostels & rooms, Teachers can upload homework & attendance, Students can see timetable & submit homework, and Parents can login from home to see child's progress, fees, and attendance. You are the developer team hired to build it.

**Tools Required:** VS Code, XAMPP (Apache, MySQL, PHP), Chrome Browser, GitHub Account, Bootstrap 5

 **LAB 01: HTML5 Structure & Semantic Tags**

**Objective: Create basic structure of the boarding institute portal.**

**Tasks:**

1\. Create \`index.html\` with DOCTYPE, header, nav, main, section, footer

2\. Create 3 pages: Home, About Hostel Life, Admissions linked via \`\<nav\>\`

3\. On Home page add: Boarding logo, tagline "Home Away From Home", 3 hostels names using headings and lists

4\. Add Daily Routine using HTML Table (Time, Activity \- 6am Wakeup, 7am Breakfast, 8am Classes, 6pm Sports, 9pm Lights Off)

Deliverable: 3 linked pages.

**Viva:** Difference between div and semantic tags? What is HTML5?

 **LAB 02: HTML5 Forms & Media**

**Objective: Boarding Admission Form**

**Tasks:**

1\. Create \`admission.html\` with form: Student Name, Age, Class Applying (5th-10th Dropdown), Previous School, Hostel Preference (Hostel A/B Radio), Parent Name, Parent Phone, Medical History (Textarea), Password

2\. Use HTML5 validations: required, phone pattern, age min 8 max 18

3\. Add embedded video "A Day in Boarding School" and Google Map iframe of Murree location

Deliverable: Validated admission form.

 **LAB 03: CSS3 Fundamentals \- Selectors, Box Model**

**Objective: Style the boarding portal**

**Tasks:**

1\. Link external \`style.css\`

2\. Style navigation bar, make it horizontal, hover effect

3\. Apply Box Model: border, padding, margin to room cards (Room 101, Capacity 3, Facilities: Bed, Cupboard, Study Table)

4\. Use Google Fonts and school colors Navy Blue & Gold

Deliverable: Styled Home page.

 **LAB 04: Advanced CSS \- Flexbox, Grid & Responsive Design**

**Objective: Make portal responsive**

**Tasks:**

1\. Convert Weekly Mess Menu into 7-column layout using Grid (Monday to Sunday \- Breakfast, Lunch, Dinner)

2\. Add media queries: On mobile, 7 columns become 1 column

3\. Create responsive hostel facility cards with Flexbox

Viva: Flexbox vs Grid?

 **LAB 05: CSS Framework \- Bootstrap 5**

**Objective: Professional UI for Parent Portal**

**Tasks:**

1\. Rebuild Home page using Bootstrap: Navbar, Carousel with hostel, classroom, playground images, Cards, Footer

2\. Make Parent Login form responsive using \`form-control\`, \`btn\`

3\. Add Alerts for "Fees Due \- Last Date 30th Oct" and "Room Full"

Deliverable: Bootstrap version of portal.

 **LAB 06: JavaScript Basics \- DOM & Events**

**Objective: Client-side interactivity for boarding**

**Tasks:**

1\. On admission form, check room availability \- If Hostel A selected, show "Room 101 \- 1 seat left" using DOM

2\. Create live character counter for "Why you want to join boarding?" textarea (max 200\)

3\. Create button "Check Today's Mess Menu" \- on click show today's menu using Date() object

Deliverable: JS file \`script.js\`.

 **LAB 07: JavaScript Advanced \- Form Validation & LocalStorage**

**Objective: Real validation for boarding**

**Tasks:**

1\. Write custom JS validation: Roll No format OAK-2023-001, Parent Email must be valid

2\. Create Fees Calculator: Select Class \+ Hostel Type \-\> Calculate Total Fees (Tuition \+ Hostel \+ Mess)

3\. Store admission data in LocalStorage and show in table below form

Viva: What is LocalStorage vs SessionStorage?

 **LAB 08: Introduction to PHP & XAMPP**

**Objective: Server-side start**

**Tasks:**

1\. Install XAMPP, run Apache

2\. Create \`info.php\` with \`\<?php echo phpinfo(); ?\>\`

3\. Convert \`admission.html\` to \`admission.php\` and handle POST: Display "Welcome to Oakwood,\! Your Hostel: "

4\. Learn \`include()\` \- make header.php and footer.php with student name and hostel no

Deliverable: PHP working environment.\[Name\]\[Hostel\]

 **LAB 09: PHP \+ MySQL Database Connectivity**

**Objective: Database Design for Boarding**

**Tasks:**

1\. In phpMyAdmin, create database \`oakwood\_boarding\`

2\. Create tables: \`students(id, name, class, roll\_no, hostel\_no, room\_no, parent\_email, password\_hash)\`, \`parents(id, student\_id, email, phone)\`, \`hostels(id, hostel\_name, warden\_name)\`, \`rooms(id, hostel\_id, room\_no, capacity, occupied)\`, \`fees(id, student\_id, month, amount, status)\`, \`mess\_menu(id, day, breakfast, lunch, dinner)\`

3\. Connect PHP to MySQL using mysqli\_connect / PDO

4\. Insert admission form data into \`students\` and \`parents\` tables

Deliverable: SQL file \+ connection code.

 **LAB 10: CRUD Operations \- Warden Admin Panel**

**Objective: Build Warden side**

**Tasks:**

1\. Create \`admin/rooms.php\` \- Warden can CREATE new room and assign student to room

2\. Create \`admin/view\_students.php\` \- READ all students with hostel & room no

3\. Add UPDATE room allocation and DELETE student

4\. Add logic: If occupied \== capacity, show "Room Full" and disable allocation

Deliverable: Full CRUD for Room Management.

 **LAB 11: Session Management & Authentication**

**Objective: 3-Way Login System**

**Tasks:**

1\. Create \`login.php\` with Role Selection: Student, Parent, Warden \- Check email/password from respective table

2\. Use \`session\_start()\` \- If login success, set \`\$\_SESSION\['role'\]\` and \`user\_id\` and redirect: Student-\> student\_dashboard.php, Parent-\> parent\_dashboard.php, Warden-\> admin panel

3\. Protect all dashboards: If session not set, redirect to login

4\. Create \`logout.php\` using \`session\_destroy()\`

**Viva:** How to handle 3 different roles with Session? Difference between Session, Cookie, LocalStorage?

 **LAB 12: File Upload & Homework Submission**

**Objective: Homework system for boarding**

**Tasks:**

1\. Teacher uploads homework: Create form with \`enctype="multipart/form-data"\` for PDF

2\. Student view homework list and upload submission: In PHP, handle \`\$\_FILES\`, validate PDF only, size \<2MB, move to \`/homework\_submissions/\` folder

3\. Save file path in \`submissions\` table

Deliverable: File upload feature.

 **LAB 13: AJAX & JSON \- No Page Reload**

**Objective: Modern Web for Parent Portal**

**Tasks:**

1\. Use AJAX (Fetch API) \- In Parent Dashboard, when parent selects child, show attendance without page reload

2\. On Mess Menu page, select day \-\> show menu of that day via AJAX \- Create \`get\_mess.php\` which returns JSON

3\. Display result using JavaScript

**Viva:** What is AJAX and why we use it for Parent Portal?

 **LAB 14: REST API & Final Integration**

**Objective: Connect Frontend to Backend**

**Tasks:**

1\. Create simple API: \`api/get\_notices.php\` that returns hostel/mess/academic notices in JSON (e.g., "Tomorrow Mess Off")

2\. Create \`api/get\_fees.php\` that returns due fees for a student in JSON

3\. Use JS fetch() to get notices from API and display on Home page notice board

4\. Integrate all labs: Admission saves to DB, Room allocation works, Homework flow works, Parent sees real data

Deliverable: Integrated boarding portal.

 **LAB 15 & 16: Final Project, Security & Deployment**

**Objective: Professional Deployment**

**Tasks:**

1\. Apply Security: Prevent SQL Injection using Prepared Statements (important for fees), XSS using htmlspecialchars()

2\. Hash passwords for all 3 roles using password\_hash()

3\. Host website on 000webhost / InfinityFree / Vercel

4\. Push code to GitHub, add README.md with features: Hostel Allocation, Mess Menu, Parent Portal, Fees Tracking

5\. Final Viva \+ Demo: 5 minutes per group \- Roleplay as Warden showing room allocation, Student submitting homework, Parent checking progress

Final Submission Checklist:

1\. GitHub Repository Link

2\. Live Hosted Website Link

3\. Database SQL file \`oakwood\_boarding.sql\`

4\. Project Report (5 pages): Introduction (Why boarding needs portal), ER Diagram, Tools Used, Screenshots (Room Allocation, Mess Menu, Parent Portal, Fees), Future Improvements (Mobile App for Parents)  
**Note: Each student will submit there own individual report before the submission of the final submission of the Lab Mannual. And 1 USB with all students data in soft form.**

