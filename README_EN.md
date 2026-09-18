# EUREKA - Online Tutoring Platform

[Versão Portuguesa](README.md)

> A comprehensive online tutoring ecosystem connecting tutors and tutees for personalized learning sessions.

## Authors

| Name                            | E-Mail                   | Grade |
| ------------------------------- | ------------------------ | ----- |
| Ana Catarina Monteiro de Sousa  | up202306419@edu.fe.up.pt | 17.2  |
| Matilde de Sá Nogueira de Sousa | up202305502@edu.fe.up.pt | 17.2  |
| Vitor de Sá Carneiro Bizarro    | up202007888@edu.fe.up.pt | 16.2  |

## Academic Context

- **Course:** LTW (Laboratório de Tecnologias Web)
- **Institution:** FEUP — Faculty of Engineering of the University of Porto
- **Year/Semester:** 2024/2025 — 2nd semester
- **Final Grade:** 17.2 / 20.0

## Description

**EUREKA** is a comprehensive online tutoring ecosystem designed to bridge the gap between academic expertise and student needs. Developed as part of the LTW course, the platform empowers tutors to share their knowledge across diverse subjects while providing tutees with a streamlined interface to discover, book, and attend personalized learning sessions.

Key architectural highlights include a robust session management system, a secure messaging infrastructure for seamless coordination, and a transparent review system that ensures high-quality educational standards. Whether mastering complex mathematics or exploring creative arts, EUREKA provides the tools necessary for an effective and flexible learning experience.

### Features

**User:**

- [x] Register a new account.
- [x] Log in and out.
- [x] Edit their profile, including their name, username, password, and email.

**Freelancers:**

- [x] List new services, providing details such as category, pricing, delivery time, and service description, along with images or videos.
- [x] Track and manage their offered services.
- [x] Respond to inquiries from clients regarding their services and provide custom offers if needed.
- [x] Mark services as completed once delivered.

**Clients:**

- [x] Browse services using filters like category, price, and rating.
- [x] Engage with freelancers to ask questions or request custom orders.
- [x] Hire freelancers and proceed to checkout (simulate payment process).
- [x] Leave ratings and reviews for completed services.

**Admins:**

- [x] Elevate a user to admin status.
- [ ] Introduce new service categories and other pertinent entities.
- [x] Oversee and ensure the smooth operation of the entire system.

## Technologies Used

- **Backend:** PHP
- **Database:** SQLite
- **Frontend:** Vanilla CSS, JavaScript
- **Styling:** Custom CSS with a focus on responsiveness

## Project Structure

```text
.
├── database/
│   ├── create.sql          # Schema definition
│   ├── database.db         # SQLite database
│   ├── migrate.sql         # Migrations
│   ├── populate.sql        # Seed data
│   ├── setup.sh            # Setup script
│   ├── setup_clean.sh      # Setup script (reset)
│   └── triggers.sql        # Database triggers
├── private/                # PHP code not directly exposed
│   ├── admin/              # Admin features (application review, session and review management, payments, user role elevation)
│   ├── tutee/               # Tutee features (chat, messages, payments, profile, schedule)
│   ├── auth.php
│   ├── createSession.php
│   ├── dashboard.php
│   ├── db.php
│   ├── editSession.php
│   ├── index.php
│   ├── mySessions.php
│   ├── subscribe.php
│   └── tutors.json
├── public/                 # Public assets
│   ├── images/             # Images (applications, home page, sessions, tutors)
│   ├── js/                 # Frontend scripts (autocomplete, clock, filters, header)
│   ├── pages/               # PHP/HTML pages (login, signup, sessions, profiles, tutor application, etc.)
│   ├── style/               # CSS stylesheets per page/component
│   └── tutors.json
├── index.html
├── start-server.sh          # Script to start the server
├── update_passwords.php
└── README.md
```

## Requirements

- PHP (with the built-in development server)
- SQLite 3

## How to Build / Run

### 1. Initialize the database

```bash
sqlite3 database/database.db < database/create.sql
sqlite3 database/database.db < database/populate.sql
```

### 2. Start the PHP server

```bash
php -S localhost:9000
```

Then open `http://localhost:9000` in your browser.

## Usage

Log in with one of the seeded accounts below to explore the platform as a tutee, tutor, or admin.

### Credentials

- **Admin:** `bob@example.com` / `pass123`
- **Tutor:** `alice@example.com` / `pass123`
- **Tutee:** `david@example.com` / `pass123`

## Additional Notes

The admin role currently supports elevating users and overseeing the system; adding new service categories and other entities from the admin panel is not yet implemented.
