-- ============================================================
-- CampusConnect — Campus Event & Club Management System
-- Relational schema (MySQL 8+/9)
-- ============================================================
-- Entities: Student, Club, Event, Category, Venue, Announcement
-- Relationships:
--   Membership   (Student M:N Club)   -> who belongs to which club, with a role
--   Registration (Student M:N Event)  -> who signed up for which event
--   Organizes    (Club 1:N Event)     -> a club owns its events
--   HeldAt       (Venue 1:N Event)    -> an event takes place at a venue
-- ============================================================

DROP DATABASE IF EXISTS campusconnect;
CREATE DATABASE campusconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusconnect;

-- ------------------------------------------------------------
-- Category: a shared lookup used by both clubs and events
-- (e.g. Technology, Arts, Sports, Academic, Social)
-- ------------------------------------------------------------
CREATE TABLE category (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(60)  NOT NULL UNIQUE,
    description   VARCHAR(255)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Venue: physical locations where events are held
-- ------------------------------------------------------------
CREATE TABLE venue (
    venue_id      INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    building      VARCHAR(100),
    capacity      INT NOT NULL CHECK (capacity > 0)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Student: the end users of the system
-- ------------------------------------------------------------
CREATE TABLE student (
    student_id    INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    major         VARCHAR(80),
    year          TINYINT CHECK (year BETWEEN 1 AND 6),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Club: a student club, owned by a category
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Membership: M:N between Student and Club.
-- role = 'organizer' means the student can manage the club's events.
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Event: owned by a club, held at a venue, tagged with a category
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Registration: M:N between Student and Event
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Announcement: a club posts updates to its followers/members
-- ------------------------------------------------------------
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

-- Helpful indexes for the queries the app runs most often
CREATE INDEX idx_event_date     ON event(event_date);
CREATE INDEX idx_event_club     ON event(club_id);
CREATE INDEX idx_reg_event      ON registration(event_id);
CREATE INDEX idx_membership_club ON membership(club_id);
