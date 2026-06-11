# CampusConnect — Campus Event & Club Management System

**COMP 306 — Database Management Systems · Group Project Report**

**Members:** Yusuf Osman Timur, Member 2, Member 3, Member 4, Member 5
*(replace with your actual group members)*

---

## Project Description

We created a **Campus Event & Club Management System** called **CampusConnect**.
Using our system, **students** can discover university events, search and filter
them by category, join student clubs, register for (or cancel) events, follow club
announcements, and track their own participation from a personal dashboard. **Club
organizers** can create and manage events, change an event's lifecycle status
(scheduled / completed / cancelled), view the participant list of each event, take
attendance, post announcements to their club, and analyze participation through a
per-event analytics view. The back end is a relational **MySQL** database; the front
end is a **PHP + Bootstrap 5** web application connected to the database through PDO
prepared statements.

---

## Entity-Relationship Diagram

![ER Diagram](docs/er-diagram.png)

The design has **6 entities** — `student`, `club`, `event`, `category`, `venue`,
`announcement` — and the following relationships:

- **Membership** (`student` M:N `club`) — a student belongs to clubs with a `role`
  (`member` or `organizer`).
- **Registration** (`student` M:N `event`) — a student signs up for events with a
  `status` (`registered` / `attended` / `cancelled`).
- **Organizes** (`club` 1:N `event`) — each event belongs to one organizing club.
- **Held at** (`venue` 1:N `event`) — each event takes place at one venue.
- **Categorizes** (`category` 1:N `club` and `category` 1:N `event`).
- **Posts** (`club` 1:N `announcement`).

The two M:N relationships are resolved into the junction tables `membership` and
`registration`, each with a **composite primary key**. This yields **8 tables** in
total.

---

## Relational Database Design

```sql
CREATE TABLE category (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(60)  NOT NULL UNIQUE,
    description   VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE venue (
    venue_id      INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    building      VARCHAR(100),
    capacity      INT NOT NULL CHECK (capacity > 0)
) ENGINE=InnoDB;

CREATE TABLE student (
    student_id    INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    major         VARCHAR(80),
    year          TINYINT CHECK (year BETWEEN 1 AND 6),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE club (
    club_id       INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT,
    category_id   INT NOT NULL,
    founded_date  DATE,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_club_category
        FOREIGN KEY (category_id) REFERENCES category(category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE membership (
    student_id    INT NOT NULL,
    club_id       INT NOT NULL,
    role          ENUM('member','organizer') NOT NULL DEFAULT 'member',
    joined_at     DATE NOT NULL DEFAULT (CURRENT_DATE),
    PRIMARY KEY (student_id, club_id),
    CONSTRAINT fk_membership_student
        FOREIGN KEY (student_id) REFERENCES student(student_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_membership_club
        FOREIGN KEY (club_id) REFERENCES club(club_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE event (
    event_id      INT AUTO_INCREMENT PRIMARY KEY,
    club_id       INT NOT NULL,
    venue_id      INT NOT NULL,
    category_id   INT NOT NULL,
    title         VARCHAR(150) NOT NULL,
    description   TEXT,
    event_date    DATE NOT NULL,
    start_time    TIME NOT NULL,
    capacity      INT NOT NULL CHECK (capacity > 0),
    status        ENUM('scheduled','cancelled','completed') NOT NULL DEFAULT 'scheduled',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_event_club
        FOREIGN KEY (club_id) REFERENCES club(club_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_event_venue
        FOREIGN KEY (venue_id) REFERENCES venue(venue_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_event_category
        FOREIGN KEY (category_id) REFERENCES category(category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE registration (
    student_id    INT NOT NULL,
    event_id      INT NOT NULL,
    status        ENUM('registered','attended','cancelled') NOT NULL DEFAULT 'registered',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id, event_id),
    CONSTRAINT fk_reg_student
        FOREIGN KEY (student_id) REFERENCES student(student_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_reg_event
        FOREIGN KEY (event_id) REFERENCES event(event_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE announcement (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id         INT NOT NULL,
    title           VARCHAR(150) NOT NULL,
    body            TEXT NOT NULL,
    posted_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ann_club
        FOREIGN KEY (club_id) REFERENCES club(club_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
```

Indexes are also created on the most frequently queried columns
(`event.event_date`, `event.club_id`, `registration.event_id`, `membership.club_id`).
The full script is in `db/schema.sql`.

---

## Data Sources

The database is populated with **realistic, hand-authored sample data** (`db/seed.sql`)
representing a plausible university: real-sounding student names and majors, common
campus club types (Coding Club, Robotics Society, Drama Club, …), venues, and a mix of
**past events** (with `attended` registrations) and **upcoming events** (with
`registered` registrations) so that every query returns a meaningful number of rows in
the demo. All student passwords are bcrypt-hashed; the demo password is `password123`.

Tuple counts after loading `db/seed.sql`:

| Table | Rows |
|---|---|
| category | 6 |
| venue | 6 |
| student | 20 |
| club | 12 |
| membership | 46 |
| event | 18 |
| registration | 84 |
| announcement | 8 |

---

## Advanced SQL Queries

All five live in `src/queries.php` and are wired into the running prototype.

### 1. Most popular clubs — `GROUP BY` + `HAVING`
```sql
SELECT c.club_id, c.name, cat.name AS category_name,
       COUNT(m.student_id) AS member_count
FROM club c
JOIN category cat      ON cat.category_id = c.category_id
LEFT JOIN membership m ON m.club_id = c.club_id
GROUP BY c.club_id, c.name, cat.name
HAVING COUNT(m.student_id) >= 3
ORDER BY member_count DESC, c.name
LIMIT 5;
```
**What it does:** ranks clubs by their member count and keeps only clubs with at least
3 members. **Why it is useful:** highlights the most active communities so students can
quickly find popular clubs to join. **Integration:** the *"Popular Clubs"* card on the
**Home** page.

### 2. Per-event participation analytics — conditional aggregation + `GROUP BY`
```sql
SELECT e.event_id, e.title, e.event_date, e.capacity, e.status,
       COUNT(CASE WHEN r.status <> 'cancelled' THEN 1 END) AS total_registered,
       COUNT(CASE WHEN r.status =  'attended'  THEN 1 END) AS total_attended,
       ROUND(100.0 * COUNT(CASE WHEN r.status <> 'cancelled' THEN 1 END) / e.capacity, 1)
                                                            AS fill_rate_pct
FROM event e
LEFT JOIN registration r ON r.event_id = e.event_id
WHERE e.club_id = ?
GROUP BY e.event_id, e.title, e.event_date, e.capacity, e.status
ORDER BY e.event_date DESC;
```
**What it does:** for one club, computes registrations, attendance, and a fill-rate
(registrations ÷ capacity) per event using conditional `COUNT(CASE …)`. **Why it is
useful:** lets organizers measure how well each event performs. **Integration:** the
*"Participation Analytics"* table on the **Organizer** dashboard.

### 3. Personalized event recommendations — nested subqueries (`IN` / `NOT IN`)
```sql
SELECT e.event_id, e.title, e.event_date, e.start_time,
       c.name AS club_name, cat.name AS category_name
FROM event e
JOIN club c       ON c.club_id = e.club_id
JOIN category cat ON cat.category_id = e.category_id
WHERE e.status = 'scheduled'
  AND e.category_id IN (
        SELECT c2.category_id FROM membership m
        JOIN club c2 ON c2.club_id = m.club_id
        WHERE m.student_id = ?)
  AND e.event_id NOT IN (
        SELECT r.event_id FROM registration r
        WHERE r.student_id = ? AND r.status <> 'cancelled')
ORDER BY e.event_date
LIMIT 5;
```
**What it does:** recommends upcoming events whose category matches a category of a
club the student belongs to, excluding events they already signed up for. **Why it is
useful:** drives discovery and increases event participation. **Integration:** the
*"Recommended for you"* section on the student **Dashboard**.

### 4. Clubs with no events yet — correlated subquery (`NOT EXISTS`)
```sql
SELECT c.club_id, c.name, cat.name AS category_name, c.founded_date
FROM club c
JOIN category cat ON cat.category_id = c.category_id
WHERE NOT EXISTS (SELECT 1 FROM event e WHERE e.club_id = c.club_id)
ORDER BY c.name;
```
**What it does:** finds clubs that have never organized an event. **Why it is useful:**
a campus-wide insight that surfaces inactive clubs that need encouragement.
**Integration:** the *"Clubs with no events yet"* panel on the **Organizer** dashboard.

### 5. Most active students leaderboard — `GROUP BY` + `HAVING` + `ORDER BY`
```sql
SELECT s.student_id, s.full_name, s.major,
       COUNT(r.event_id) AS events_attended
FROM student s
JOIN registration r ON r.student_id = s.student_id
WHERE r.status = 'attended'
GROUP BY s.student_id, s.full_name, s.major
HAVING COUNT(r.event_id) >= 1
ORDER BY events_attended DESC, s.full_name
LIMIT 5;
```
**What it does:** ranks students by how many events they actually attended. **Why it is
useful:** gamifies participation with a leaderboard. **Integration:** the *"Top
Participants"* card on the **Home** page.

---

## Screenshots

**Home page** (popular clubs + top participants + upcoming events):
![Home](docs/01-home.png)

**Browse events** (search, category filter, live capacity bars):
![Events](docs/02-events.png)

**Student dashboard** (my clubs, my events, personalized recommendations):
![Dashboard](docs/03-dashboard.png)

**Organizer dashboard** (analytics, attendance, status control, announcements):
![Organizer](docs/04-organizer.png)

**Clubs directory:**
![Clubs](docs/05-clubs.png)

**Student profile** (editable details + activity stats):
![Profile](docs/06-profile.png)
