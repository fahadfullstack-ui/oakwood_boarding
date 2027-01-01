# ER Diagram — Oakwood Boarding Institute (`oakwood_boarding`)

```mermaid
erDiagram
    HOSTELS ||--o{ ROOMS : contains
    STUDENTS ||--o{ PARENTS : has
    STUDENTS ||--o{ FEES : billed
    STUDENTS ||--o{ ATTENDANCE : tracks
    STUDENTS ||--o{ SUBMISSIONS : submits
    HOMEWORK ||--o{ SUBMISSIONS : receives
    STAFF_USERS ||--o{ HOMEWORK : uploads

    HOSTELS {
        int id PK
        varchar hostel_name UK
        varchar warden_name
        varchar description
        timestamp created_at
    }

    ROOMS {
        int id PK
        int hostel_id FK
        varchar room_no UK
        int capacity
        int occupied
        varchar facilities
        timestamp created_at
    }

    STAFF_USERS {
        int id PK
        varchar name
        varchar email UK
        enum role "warden, teacher"
        varchar department
        varchar password_hash
        timestamp created_at
    }

    STUDENTS {
        int id PK
        varchar name
        tinyint age
        varchar class
        varchar previous_school
        varchar roll_no UK
        varchar hostel_no
        varchar room_no
        text medical_history
        varchar parent_email
        varchar password_hash
        timestamp created_at
    }

    PARENTS {
        int id PK
        int student_id FK
        varchar parent_name
        varchar email UK
        varchar phone
        varchar password_hash
        timestamp created_at
    }

    FEES {
        int id PK
        int student_id FK
        varchar month
        decimal amount
        date due_date
        enum status "Paid, Due, Overdue"
        timestamp created_at
    }

    MESS_MENU {
        int id PK
        enum day UK "Mon-Sun"
        varchar breakfast
        varchar lunch
        varchar dinner
    }

    HOMEWORK {
        int id PK
        varchar title
        varchar subject
        varchar class_name
        date due_date
        varchar file_path
        int uploaded_by FK
        timestamp created_at
    }

    SUBMISSIONS {
        int id PK
        int homework_id FK
        int student_id FK
        varchar file_path
        varchar remarks
        timestamp submitted_at
    }

    ATTENDANCE {
        int id PK
        int student_id FK
        date attendance_date
        enum status "Present, Absent, Leave"
    }

    NOTICES {
        int id PK
        varchar title
        enum category "Hostel, Mess, Academic, Fees"
        text message
        timestamp created_at
    }
```

## Final Submission Checklist

- [x] Working Website (All modules built & verified locally on WAMP)
- [x] Database SQL file (`oakwood_boarding.sql` with 11 normalized tables + realistic seed data)
- [x] ER Diagram (all tables & foreign key relationships documented above)
- [x] `README.md` with setup instructions, API endpoints, and demo credentials
- [ ] GitHub Repository Link (add after pushing to your GitHub account)
- [ ] Live Hosted Website Link (add after deploying to InfinityFree / PHP+MySQL host)
- [ ] Final Lab Manual DOCX/PDF with live code & browser screenshots + Viva Q&A
- [ ] 5-Page Project Report (Intro, ER Diagram, Tools Used, Screenshots, Future Improvements)
