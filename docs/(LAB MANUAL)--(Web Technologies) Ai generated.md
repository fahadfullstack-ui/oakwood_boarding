

Table of Contents

**Main Project: "Oakwood Boarding Institute Management System"**

**Scenario:**   
Oakwood Boarding Institute is a residential boarding school in Murree with 500+ students living on campus. Parents live far away. The institute needs a web portal where Wardens can manage hostels & rooms, Teachers can upload homework & attendance, Students can see timetable & submit homework, and Parents can login from home to see child's progress, fees, and attendance. You are the developer team hired to build it.  
**Tools Required:** 

* VS Code  
* XAMPP (Apache, MySQL, PHP)  
* Chrome Browser  
* GitHub Account  
* Bootstrap 5

**LAB 01**   
**HTML5 Structure & Semantic Tags**

**Objective:** Create basic structure of the boarding institute portal.  
**Task 1: Create \`index.html\` with DOCTYPE, header, nav, main, section, footer**  
**Step 1:** **Create a project folder;**

* Create a folder on your computer named Oakwood\_Project.  
* Open VS Code. Click File \> Open Folder and open Oakwood\_Project.

**Step 2: Create HTML files;**

* In VS Code, open the Explorer panel.  
* Right-click on your project folder. Select New File.  
* Create these three files:  
  * index.html  
  * about.html  
  * admission.html  
* Put any small image in this folder and name it logo.png.

**Step 3: Create the basic HTML structure;**

* Open index.html. Type “\!” and press Enter.  
* VS Code will automatically create the basic HTML structure.  
* Add the following semantic tags inside the \<body\>:  
* \<header\> for the website heading.  
  * \<nav\> for navigation links.  
  * \<main\> for the main content.  
  * \<section\>\` for different sections.  
  * \<footer\> for the bottom information.

**Task 2: Create 3 pages: Home, About Hostel Life, Admissions linked via \`\<nav\>\`**

* Open the index.html file.  
* Inside \<header\>, add three navigation links using the \<a\> tag.  
* Use **href** to connect each page and save the file.

Navigation code:

**Task 3: On Home page add: Boarding logo, tagline "Home Away from Home", 3 hostels names using headings and lists**

* Open index.html.  
* Inside \<header\> (above \<nav\>), add the boarding logo (\<img\>), heading (\<h1\>), and tagline “Home Away from Home”.  
* Inside \<main\>, add a \<section\> with a heading and \<ul\> list for 3 hostels.

Logo & Tagline code:  
Hostel list code:

**Task 4: Add Daily Routine using HTML Table (Time, Activity \- 6am Wakeup, 7am Breakfast, 8am Classes, 6pm Sports, 9pm Lights Off)**  
**Step 1: Add Daily Routine Table;**

* Inside \<main\>, add another \<section\>.  
* Add the heading \<h2\>Daily Routine\</h2\>.  
* Create an HTML \<table\> with **Time** and **Activity**.

Table Code:

**Step 2: Add Footer & Complete about.html and admission.html;**

* Inside \<footer\> of index.html, add the institute copyright text.  
* Open about.html and paste this code:

about.html code:

* Open admission.html and   
  paste this code:

admission.html **code:**

**Step 3: Run in Chrome Browser;**

* Save all files (Ctrl \+ S).  
* Double-click index.html in your folder to open it in **Chrome**.  
* Click all 3 links to check your deliverables.

**Result:**

**Viva:** Difference between div and semantic tags? What is HTML5?  
**Difference b/w:**

| Div Tag | Semantic Tags |
| ----- | :---: |
| It is used to group different elements together. | Semantic tags give meaning to the content. |
| It does not tell the browser what type of content it contains. | They tell the browser what the content is about. |
| Example:  \<div\>                         \<p\>Hello world\</p\>                  \</div\> Result: Hello World | Examples: \<header\>, \<footer\>, \<article\>, \<nav\> and \<section\>. |

**What is HTML5?**  
HTML5 is the latest major version of HTML used to create and design web pages.  
Features:

* It supports audio and video.  
* It provides semantic tags.  
* It supports graphics.  
* It helps create modern websites.  
* It works on different devices.

**LAB 02**  
**HTML5 Forms & Media**

**Objective:** Boarding Admission Form  
**Tasks 1: Create \`admission.html\` with form: Student Name, Age, Class Applying (5th-10th Dropdown), Previous School, Hostel Preference (Hostel A/B Radio), Parent Name, Parent Phone, Medical History (Text-area), Password.**

**Step 1: Open admission.html in VS Code;**

* Open your Oakwood\_Project folder in VS Code.  
* Click on admission.html to open it.  
* Put any short .mp4 video file inside your Oakwood\_Project folder and rename it day-in-boarding-school.mp4.

**Step 2: Create the Form Box inside \<main\>**

* Go to the \<main\> section of admission.html.  
* Add a \<section\> with the heading \<h2\>Boarding Admission Form\</h2\> and an empty \<form\> tag. (We will add all inputs inside this \<form\> one by one in the next steps).

Code:

**Task 2: Use HTML5 validations: required, phone pattern, age min 8 max 18\.**  
**Step 1: Add Student Name & Age**

* Inside \<form\>, add a text box (type="text") for **Student Name**.  
* Add a number box (type="number") for **Age** with min="8" and max="18".  
* Add required to both so they cannot be left empty.

Code: 

**Step 2: Add Class Applying & Previous School**

* Below Age, add a dropdown list (\<select\>) for **Class Applying** from 5th to 10th.  
* Below the dropdown, add a text box (type="text") for **Previous School**.

Code:

**Step 3: Add Hostel Preference (Radio Buttons)**

* Below Previous School, add two radio buttons (type="radio") so the user can pick either **Hostel A** or **Hostel B**.

Code: 

**Step 4: Add Parent Name & Parent Phone**

* Below Hostel Preference, add a text box (type="text") for **Parent Name**.  
* Add a phone box (type="tel") for **Parent Phone** with pattern="^03\[0-9\]{9} \$" so it validates an 11-digit Pakistani mobile number (like 03001234567).

Code:

**Step 5: Add Medical History, Password & Submit Button**

* Add a large text box (\<textarea\>) for Medical History**.**  
* Add a password box (type="password") for Password with minlength="6".  
* Add a Submit button (type="submit") before closing \</form\>.

Code:

**Task 3: Add embedded video "A Day in Boarding School" and Google Map iframe of Murree location.**  
**Step 1: Embed Video (“A Day in Boarding School”)**

* After closing \</section\> of the form, create a new \<section\> inside \<main\>.  
  * Add the heading \<h2\>A Day in Boarding School\</h2\>.  
  * Use the \<video\> tag with controls so play/pause buttons appear.

Code:

**Step 2: Embed Google Map (Murree Location)**

* Below the video section, create one more \<section\> inside \<main\>.  
* Add the heading \<h2\>Murree Campus Location\</h2\>.  
* Use the \<iframe\> tag to show the Google Map of Murree.

Code:

**Step 3: Complete admission.html File & Test in Chrome**

* Make sure your complete admission.html matches the code below and press Ctrl \+ S to save.  
* Open admission.html in **Chrome** and test submitting the form, playing the video, and viewing the Murree map.

Result: 

**LAB 03**  
**CSS3 Fundamentals \- Selectors, Box Model**

**Objective:** Style the boarding portal  
**Task 1: Link external \`style.css\`**

* Open your Oakwood\_Project folder in VS Code.  
  * Click the New File icon on the left side.  
  * Name the file style.css and press Enter.

**Task 2: Style navigation bar, make it horizontal, hover effect**

* In style.css, style nav a using display: inline-block; to make the navigation bar horizontal.  
* Add nav a:hover so links change to Gold (\#d4af37) when the mouse moves over them.

Code (add in style.css):

**Task 3: Apply Box Model: border, padding, margin to room cards (Room 101, Capacity 3, Facilities: Bed, Cupboard, Study Table)**  
**Step 1: Apply Box Model (border, padding, margin) to Room Cards**

* In style.css, style.room-card using CSS Box Model properties (border, padding, and margin).  
* Add clean spacing for main and borders for the Daily Routine table.

Code (add in style.css):

**Step 2: Add Room Cards in index.html**

* In index.html, go inside \<main\>.  
  * Add a \<section\> for Room Cards showing Room 101, Capacity: 3, and Facilities: Bed, Cupboard, Study Table using \<div class= “room-card”\>.

Code (add inside \<main\>):

**Task 4: Use Google Fonts and school colors Navy Blue & Gold**

* Open your style.css file.  
  * Add CSS for body to use the Poppins font.  
  * Add CSS for header and footer using school colors Navy Blue (\#0b1f3a) and Gold (\#d4af37).

Code (add in style.css):

**Link style.css & Google Fonts in index.html (Tasks 1 & 4\)**

* Open your index.html file.  
* Inside the \<head\> tag (below \<title\>), paste these two lines to connect Google Fonts (Poppins) and your external style.css file.

Code (add inside \<head\>):

**Complete style.css File & Check Output**

* Make sure your style.css file has all the CSS code below and press Ctrl \+ S to save.  
* Open index.html in **Chrome Browser** to check your **Styled Home page**.

**Complete style.css Code:**

**Result:**

**LAB 04**  
**Advanced CSS \- Flexbox, Grid & Responsive Design**

**Objective:** Make portal responsive for desktop and mobile screens.  
**Task 1: Convert Weekly Mess Menu into 7-column layout using Grid (Monday to Sunday \- Breakfast, Lunch, Dinner)**  
**Task 2: Add media queries: On mobile, 7 columns become 1 column**  
**Task 3: Create responsive hostel facility cards with Flexbox**  
**Steps:**

1. Open Visual Studio Code and create a folder named Lab04.  
2. Create a file named index.html.  
3. Write the code given below and save the file.  
4. Open index.html in a browser to view the weekly menu and hostel cards.  
5. Make the browser window narrow to check the mobile layout.

**Code:**

**Result:**  
A weekly menu appears in 7 columns on a computer. On a mobile screen, the 7 columns change into 1 column. Hostel facility cards appear in a flexible row and stack on small screens.

On Computer:

On Mobile:

**Viva:** Flexbox vs Grid?

| Grid | Flexbox |
| ----- | ----- |
| Grid is mainly used for a two-dimensional layout (rows and columns). | Flexbox is mainly used to arrange items in one direction (row or column). |
| Grid keeps a fixed column template (repeat (7, 1fr)) | Flexbox wraps leftover cards to the next line (flex-wrap: wrap) |

**LAB 05**  
**CSS Framework \- Bootstrap 5**

**Objective:** Professional UI for Parent Portal  
**Task 1: Rebuild Home page using Bootstrap: Navbar, Carousel with hostel, classroom, playground images, Cards, Footer**  
**Task 2: Make Parent Login form responsive using \`form-control\`, \`btn\`**  
**Task 3: Add Alerts for "Fees Due \- Last Date 30th Oct" and "Room Full"**  
**Steps:**

1. Create a folder named Lab05 and open it in Visual Studio Code.  
2. Create index.html and add the Bootstrap 5 CDN link.  
3. Add a navbar, image carousel, facility cards and footer.  
4. Add a responsive parent login form using form-control and btn classes.  
5. Add the two Bootstrap alerts and save the file.  
6. Open the file in a browser and check it on a small screen.

**Code:**

**Result:**   
The page displays a Bootstrap navbar, a 3-slide carousel, three facility cards, the required fee and room alerts, a parent login form and a footer. Bootstrap makes the layout responsive.

## **Important Note**

The carousel uses placeholder image links. Replace them with your own hostel, classroom and playground image files if required.

**LAB 06**  
**JavaScript Basics \- DOM & Events**

**Objective:** Client-side interactivity for boarding  
**Task 1: On admission form, check room availability \- If Hostel A selected, show "Room 101 \- 1 seat left" using DOM**  
**Task 2: Create live character counter for "Why you want to join boarding?" textarea (max 200\)**  
**Task 3: Create button "Check Today's Mess Menu" \- on click show today's menu using Date() object.**  
**Steps:**

1. Create a folder named Lab06 and open it in Visual Studio Code.  
2. Create index.html and add a hostel selection list, textarea and buttons.  
3. Create a JavaScript file named script.js.  
4. Connect script.js with index.html using a script tag.  
5. Write the JavaScript code and save both files.  
6. Open index.html in a browser and test all three functions.

**HTML Code (index.html)**

**JavaScript Code (script.js)**

**Result:**  
When Hostel A is selected, the page displays “Room 101 \- 1 seat left”. The textarea shows a live character count up to 200\. The button displays the current day and today's sample mess menu using the Date() object.

**LAB 07**  
**JavaScript Advanced \- Form Validation & LocalStorage**

**Objective:** Real validation for boarding. Add form validation, calculate admission fees, and save multiple admission records in the browser using LocalStorage.  
**Tasks 1: Write custom JS validation: Roll No format OAK-2023-001, Parent Email must be valid**  
**Task 2: Create Fees Calculator: Select Class \+ Hostel Type \-\> Calculate Total Fees (Tuition \+ Hostel \+ Mess)**  
**Task 3: Store admission data in LocalStorage and show in table below form**  
**Steps:**

1. Create a folder named Lab07 and open it in Visual Studio Code.  
2. Create two files named index.html and script.js.  
3. Add the admission form with proper labels in index.html.  
4. Write trimmed validation, fee calculation, and array-based LocalStorage functions in script.js.  
5. Connect script.js with index.html and save both files.  
6. Open index.html in a browser and test adding multiple records.

**HTML Code (index.html)**

**JavaScript Code (script.js)**

**Result:**  
The form validates the Roll No (flexible year format) and Parent Email after trimming spaces. It calculates tuition, hostel, and mess fees (3000), appends each admission record to LocalStorage without overwriting previous records, and displays all saved records in the table even after a page refresh.

**Viva: What is LocalStorage vs SessionStorage?**

| LocalStorage | SessionStorage |
| :---: | :---: |
| LocalStorage keeps data in the browser until it is explicitly cleared.  | SessionStorage keeps data only for the duration of the current tab session.  |

**LAB 08**  
**Introduction to PHP & XAMPP**  
**Objective:** Server-side start. Set up a PHP environment and display admission information safely using POST and reusable header/footer files via include().  
**Tasks 1: Install XAMPP, run Apache**  
**Task 2: Create \`info.php\` with \`\<?php echo phpinfo(); ?\>\`**  
**Task 3: Convert \`admission.html\` to \`admission.php\` and handle POST: Display "Welcome to Oakwood,\! Your Hostel: "**  
**Task 4: Learn \`include()\` \- make header.php and footer.php with student name and hostel no**  
**Steps:**

1. Install XAMPP and open the XAMPP Control Panel.  
2. Click Start in front of Apache.  
3. Open the “htdocs” folder inside the XAMPP folder and create a folder named Lab08.  
4. Create info.php, header.php, footer.php, and admission.php inside Lab08.  
5. Write the codes below and save all files.  
6. Open http\://localhost/Lab08/info.php and http\://localhost/Lab08/admission.php in a browser.

**Code:**   
**PHP Code (info.php)**

**PHP Code (header.php)**  
**PHP Code (footer.php)**

**PHP Code (admission.php)**

**Result:**  
Apache runs the PHP pages through localhost. info.php displays the PHP configuration. admission.php displays the reusable header and footer using include(), safely processes POST data using isset() and htmlspecialchars(), and prints the student's welcome message and hostel.

**LAB 09**  
**PHP \+ MySQL Database Connectivity**  
**Objective:** Create the Oakwood Boarding database with proper foreign keys, connect PHP with MySQL, and securely insert admission data using an HTML form and prepared statements.  
**Software Required:**  
XAMPP (Apache & MySQL), phpMyAdmin, Visual Studio Code, and a web browser.

**Task 1: In phpMyAdmin, create database “oakwood\_boarding”**  
**Task 2: Create tables: students (id, name, class, roll\_no, hostel\_no, room\_no, parent\_email, password\_hash), parents (id, student\_id, email, phone), hostels (id, hostel\_name, warden\_name), rooms (id, hostel\_id, room\_no, capacity, occupied), fees (id, student\_id, month, amount, status), mess\_menu (id, day, breakfast, lunch, dinner)**  
**Task 3: Connect PHP to MySQL using mysqli\_connect / PDO**  
**Task 4: Insert admission form data into \`students\` and \`parents\` tables**  
**Steps:**

1. Open XAMPP Control Panel and start Apache and MySQL.  
2. Open http\://localhost/phpmyadmin in a browser.  
3. Select the SQL tab in phpMyAdmin, paste the SQL code given below, and click Go to create the database and tables.  
4. Create a folder named Lab09 inside htdocs.  
5. Create db.php, admission\_form.html, and save.php inside Lab09.  
6. Open http\://localhost/Lab09/admission\_form.html, submit the form, and verify the inserted records in phpMyAdmin.

**SQL Code (oakwood\_boarding.sql)**

**PHP Code (db.php)**

**HTML Form (admission\_form.html)**

**PHP Code (save.php)**

**Result:**  
The oakwood\_boarding database contains six normalized tables (students, parents, hostels, rooms, fees, and mess\_menu) linked with proper FOREIGN KEY constraints. Submitting admission\_form.html sends data to save.php, which safely inserts the records into both students and parents using MySQLi prepared statements.

**LAB 10**  
**CRUD Operations \- Warden Admin Panel**

**Objective:** Build the Warden side of the Boarding Hostel Management System. The warden can add rooms, allocate students, view student details, update room allocation and delete student records. 

**Task 1: Create “admin/rooms.php” \- Warden can CREATE new room and assign student to room**  
First, in phpMyAdmin, select boarding\_hostel and run this query so that you have sample students.

In VS Code, open the admin folder and create rooms.php. This form accepts a room number, capacity and student ID. It checks the current room occupancy before allocating the student

**Result:** First, the code counts students already assigned to the selected room. If the count has reached the capacity, it displays Room Full. Otherwise, it saves the room and updates the student's room number.

**Task 2: Create “admin/view\_students.php” \- READ all students with hostel & room no**  
This page reads student records from the students table and displays each student's ID, name, hostel and room number.

**Task 3: Add UPDATE room allocation and DELETE student**  
Create admin/update\_delete.php. Add a form that accepts a student ID and a new room number. The Update Room button changes the allocation. The Delete Student button removes that student's record.

**Result:** UPDATE changes the room\_no for the selected student. DELETE removes the student whose ID is entered. Use a valid student ID from the student list.

**Task 4: Add logic: If occupied \== capacity, show "Room Full" and disable allocation**  
Open the rooms page in your browser. Try allocating students until the room reaches its capacity. The next allocation should show Room Full.  
**Deliverable: Full CRUD for Room Management.**

**LAB 11**  
**Session Management & Authentication**

**Objective:** 3-Way Login System  
**Task 1: Create “login.php” with Role Selection: Student, Parent, Warden \- Check email/password from respective table**

* First, run the following query in phpMyAdmin to add test user accounts for testing the practical.

* Create “login.php” in the main folder. The user enters an email, password and role. PHP checks all three values in the user table.

**Task 2: Use “session\_start()” \- If login success, set “\$\_SESSION\['role'\]” and “user\_id” and redirect:**   
**Student-\> student\_dashboard.php, Parent-\> parent\_dashboard.php, Warden-\> admin panel**

* session\_start() starts a session. If the account is correct, the user's role and ID are stored in the session. The role decides which dashboard opens.   
* Create three simple dashboard files in the main folder (and admin folder for Warden).

**Task 3: Protect all dashboards: If session not set, redirect to login**  
Create the includes folder and add “auth\_check.php”. Add this file at the top of every protected dashboard using require. It sends a visitor to login.php if no user session exists.

At the very top of student\_dashboard.php and parent\_dashboard.php, add: require 'includes/auth\_check.php';   
For admin/index.php, add: require '../includes/auth\_check.php';

**Task 4: Create “logout.php” using “session\_destroy()”**  
Create “logout.php” in the main folder. When the user clicks Logout, the session data is cleared and the user is sent back to the login page.

**Result:** Student, Parent and Warden can log in through one login page, open their own dashboard, and log out safely.

**Viva: How to handle 3 different roles with Session? Difference between Session, Cookie, LocalStorage?**

**LAB 12**  
**File Upload & Homework Submission**

**Objective:** Homework system for boarding  
**Task 1: Teacher uploads homework: Create form with “enctype="multipart/form-data"” for PDF**  
Inside “boarding\_hostel”, create a folder named “homework”. The PHP code will also create “homework\_submissions” when the first student submission is uploaded. 

Create upload.php inside the teacher folder. The form uses (enctype="multipart/form-data")so that the browser can send a selected file to PHP.

**Result:** PHP checks the file extension and file size. Only PDF files up to 2MB are accepted. The file is moved into the homework folder and its path is saved in the homework table

**Task 2: Student view homework list and upload submission: In PHP, handle “\$\_FILES”, validate PDF only, size \<2MB, move to “/homework\_submissions/” folder**  
Create “student/list.php”. This page reads homework titles and file paths from the database.

Now create “student/submit.php”. The student enters their student ID and homework ID, selects a PDF file and submits it. PHP checks the file type and size before saving it.

**Task 3: Save file path in “submissions” table**  
After validation, the file is moved to homework\_submissions. The file path, student ID and homework ID are saved in the submissions table using the prepared statement above.  
**Deliverable: File upload feature.**

**LAB 13**  
**AJAX & JSON \- No Page Reload**

**Objective:** Modern Web to show Parent Portal information without refreshing the page.  
**Task 1: Use AJAX (Fetch API) \- In Parent Dashboard, when parent selects child, show attendance without page reload**  
**Task 2: On Mess Menu page, select day 🡪 show menu of that day via AJAX \- Create “get\_mess.php” which returns JSON**  
**Task 3: Display result using JavaScript**  
**Software Required:** Visual Studio Code, XAMPP and a web browser.  
**STEPS:**

1. Start Apache in XAMPP and open htdocs.  
2. Create a folder named Lab13.  
3. Create index.html, script.js, attendance.php and get\_mess.php.  
4. Add child and day selection controls in index.html.  
5. Write PHP files to return attendance and mess menu in JSON.  
6. Use JavaScript fetch() to get data and display it.  
7. Open the project through localhost and test both buttons.

**HTML code (index.html)**

**JavaScript Code (script.js)**

**PHP Code (attendance.php)**

**PHP Code (get\_mess.php)**

**Result:** Selecting a child shows attendance. Selecting a day shows that day's mess menu. The page does not reload.

**Viva: What is AJAX and why we use it for Parent Portal?**  
AJAX exchanges data with a server in the background and updates part of a web page without reloading the whole page.   
We use AJAX in a Parent Portal so parents can check attendance, grades, notices, and fee status—or submit forms and replies—with partial screen updates, lower data usage, and no full page reloads or lost scroll position.  
**LAB 14**  
**REST API & Final Integration**

**Objective:** Connect Frontend to Backend  
**Task 1: Create simple API: “api/get\_notices.php” that returns hostel/mess/academic notices in JSON (e.g., "Tomorrow Mess Off")**  
**Task 2: Create “api/get\_fees.php” that returns due fees for a student in JSON**  
**Task 3: Use JS fetch() to get notices from API and display on Home page notice board**  
**Task 4: Integrate all labs: Admission saves to DB, Room allocation works, Homework flow works, Parent sees real data**  
**Software Required:** Visual Studio Code, XAMPP, PHP and a web browser.  
**STEPS:**

1. Create Lab14 folder and an api folder inside it.  
2. Create get\_notices.php to return notices in JSON.  
3. Create get\_fees.php to return a student's due fees in JSON.  
4. Add notice and fee areas to the home page.  
5. Use JavaScript fetch() to get and display API data.  
6. Connect admission saving, room allocation and homework flow with the database.  
7. Run the project on localhost and test the results.

**PHP Code (api/get\_notices.php)**

**PHP Code (api/get\_fees.php)**

**JavaScript Code (app.js)**

**HTML Display Area**

\<h3\>Notice Board\</h3\>\<div id="notice"\>\</div\>  
\<h3\>Fees\</h3\>\<p id="fees"\>\</p\>  
\<script src="app.js"\>\</script\>

**Result:** The home page shows notices such as "Tomorrow Mess Off" and the student's due fees.  
**Integration Tasks:**   
Connect admission form data to the database, make room allocation work, connect the homework submission/checking flow, and let parents view updated information.

**LAB 15 & 16**  
**Final Project, Security & Deployment**

**Objective:** Secure the boarding portal and publish it online.  
**Task 1: Apply Security: Prevent SQL Injection using Prepared Statements (important for fees), XSS using htmlspecialchars()**  
**Task 2: Hash passwords for all 3 roles using password\_hash()**  
**Task 3: Host website on 000webhost / InfinityFree / Vercel**  
**Task 4: Push code to GitHub, add README.md with features: Hostel Allocation, Mess Menu, Parent Portal, Fees Tracking**  
**Task 5: Final Viva \+ Demo: 5 minutes per group \- Roleplay as Warden showing room allocation, Student submitting homework, Parent checking progress**  
**Final Submission Checklist:**  
**1\. GitHub Repository Link**  
**2\. Live Hosted Website Link**  
**3\. Database SQL file “oakwood\_boarding.sql”**

**Software Required**: Visual Studio Code, XAMPP, PHP, MySQL, Git and a browser.  
**STEPS:**

1. Use prepared statements for database queries to prevent SQL injection.  
2. Use htmlspecialchars() when displaying user text to help prevent XSS.  
3. Hash passwords for all three roles using password\_hash().  
4. Test the website on localhost.  
5. Choose hosting and check that it supports the project's PHP and database needs.  
6. Upload files and configure the database connection.  
7. Create a GitHub repository and push the project code.  
8. Add README.md with the portal features.  
9. Test the live website and prepare the five-minute group demo.

**PHP Security Code**

**GitHub Commands**

git init  
git add.  
git commit \-m "Boarding portal project"  
git branch \-M main  
git remote add origin YOUR\_REPOSITORY\_URL  
git push \-u origin main

**README.md Features**

1. Hostel Allocation  
2. Mess Menu  
3. Parent Portal  
4. Fees Tracking

**Final Viva \+ Demo**  
Demonstrate the warden allocating a room, a student submitting homework, and a parent checking progress. Each group gets about five minutes.

**Final Submission Checklist**  
☐ GitHub Repository Link  
☐ Live Hosted Website Link  
☐ Database SQL file: oakwood\_boarding.sql  
☐ Five-page project report

The report includes introduction, ER diagram, tools used, screenshots of Room Allocation, Mess Menu, Parent Portal and Fees, plus future improvements such as a parent mobile app.  
Result: The Parent Portal API, integration, security and deployment tasks have been practiced.

**Project Report (5 pages): Introduction (Why boarding needs portal), ER Diagram, Tools Used, Screenshots (Room Allocation, Mess Menu, Parent Portal, Fees), Future Improvements (Mobile App for Parents)**  
**Note: Each student will submit their own individual report before the submission of the final submission of the Lab Manual. And 1 USB with all student’s data in soft form.**  
