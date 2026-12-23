# Student Dashboard

Student Dashboard is a PHP and MySQL web application built during my first internship. It provides separate admin and student/user areas for managing academic information.

## Features

### Admin
- Admin login and dashboard
- Student and user management
- Course management
- Assignment creation and status tracking
- Exam management
- Announcements and reminders
- Media and subject-file uploads
- Admin profile and password settings

### Student / User
- Registration and login
- Student dashboard
- Course and exam views
- Assignment submission
- Announcements and notifications
- Media uploads
- Profile, privacy, and password settings

## Screenshots

**Student dashboard**

![Student dashboard](docs/screenshots/dashboard.jpg)

**Notifications**

![Notifications](docs/screenshots/notifications.jpg)

**Exams**

![Exams](docs/screenshots/exams.jpg)

**Admin dashboard**

![Admin dashboard](docs/screenshots/admin-dashboard.jpg)

**Manage subjects**

![Manage subjects](docs/screenshots/manage-subjects.jpg)

**Manage assignments**

![Manage assignments](docs/screenshots/manage-assignments.jpg)

## Tech stack

- PHP
- MySQL
- HTML, CSS, and JavaScript
- XAMPP for local development

## Project structure

```txt
.
├── admin/       # Admin pages and management workflows
├── user/        # Student/user pages and workflows
├── config.php   # Local database configuration
└── index.php    # Application entry point
```

## Run locally

1. Install and start Apache and MySQL in XAMPP.
2. Place this project inside the XAMPP `htdocs` folder.
3. Create the required MySQL database and configure the local database settings in `config.php`.
4. Open the project through `http://localhost/Student-Dashboard/` in a browser.

## Status

This was an early internship project and is kept as a record of my PHP/MySQL learning and development experience.

## Future work

- Add screenshots
- Add database schema/setup SQL
- Improve validation and security
- Refactor duplicated admin/user code
- Select and add a license
