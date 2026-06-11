# CampusConnect — Campus Event & Club Management System

A DBMS-powered web app where **students** discover university events, join clubs,
register for events, and follow club activity, while **club organizers** create and
manage events, view participant lists, and analyze participation.

Built for **COMP 306 (Database Management Systems)** with a **MySQL** back end and a
**PHP + Bootstrap** front end.

---

## Tech stack
- **Database:** MySQL 8+/9 (relational)
- **Back end:** PHP 8 (PDO, prepared statements)
- **Front end:** server-rendered PHP views + Bootstrap 5
- No framework / no build step — easy to run on the graders' machines.

## Project structure
```
campusconnect/
├── config/config.php      # DB credentials (env-overridable)
├── db/
│   ├── schema.sql         # CREATE DATABASE + all tables (run first)
│   └── seed.sql           # realistic sample data (run second)
├── src/
│   ├── db.php             # PDO connection + query helpers
│   ├── auth.php           # login / sessions / roles
│   ├── helpers.php        # escaping, urls, flash messages
│   └── queries.php        # all SQL incl. the 5 ADVANCED queries
├── views/                 # one file per page (+ layout.php)
└── public/
    ├── index.php          # front controller (router + POST actions)
    └── assets/styles.css
```

---

## Setup & run

### 1. Start MySQL and load the database
```bash
# from the project root
mysql -u root -p < db/schema.sql
mysql -u root -p < db/seed.sql
```

### 2. Configure the connection
Edit `config/config.php` (defaults assume MySQL on `127.0.0.1:3306`, user `root`).
You can also override via environment variables: `CC_DB_HOST`, `CC_DB_PORT`,
`CC_DB_NAME`, `CC_DB_USER`, `CC_DB_PASS`.

### 3. Serve the app
```bash
php -S 127.0.0.1:8088 -t public
```
Open <http://127.0.0.1:8088/>.

### Demo login
Every seeded student uses the password **`password123`**.
- `yusuf@campus.edu` — organizer of *Coding Club* and *AI Research Group*
- `selin@campus.edu`, `mert@campus.edu`, … — regular members

---

## Database design

### Entities (6)
`Student`, `Club`, `Event`, `Category`, `Venue`, `Announcement`

### Relationships
| Relationship | Tables | Type |
|---|---|---|
| Membership | Student ↔ Club | M:N (role = member / organizer) |
| Registration | Student ↔ Event | M:N (status = registered / attended / cancelled) |
| Organizes | Club → Event | 1:N |
| Held at | Venue → Event | 1:N |
| Categorized | Category → Club / Event | 1:N |

Tables (8 total): `category`, `venue`, `student`, `club`, `membership`,
`event`, `registration`, `announcement` — with primary keys, foreign keys,
`CHECK` constraints, `ENUM`s and indexes (see `db/schema.sql`).

### Sample data volume
20 students · 12 clubs · 18 events · 46 memberships · 84 registrations · 8 announcements · 6 categories · 6 venues.

---

## The 5 advanced SQL queries
All live in `src/queries.php` and are wired into the UI.

1. **`q_popular_clubs`** — `GROUP BY` + `COUNT` + `HAVING`: clubs ranked by member
   count (≥ 3 members). → *Home: "Popular Clubs"*.
2. **`q_club_event_analytics`** — aggregation with conditional `COUNT(CASE …)` +
   `GROUP BY`, computing fill-rate vs. capacity per event. → *Organizer dashboard:
   "Participation Analytics"*.
3. **`q_recommended_events`** — nested subqueries (`IN` over the student's club
   categories, `NOT IN` to exclude events already joined). → *Student dashboard:
   "Recommended for you"*.
4. **`q_clubs_without_events`** — correlated subquery with `NOT EXISTS`. →
   *Organizer dashboard: "Clubs with no events yet"*.
5. **`q_active_students_leaderboard`** — `GROUP BY` + `HAVING` + `ORDER BY`:
   students ranked by events attended. → *Home: "Top Participants"*.

---

## Features
- Student auth (register / login, bcrypt password hashing, sessions).
- Browse & search events, filter by category, see live capacity.
- Register / cancel registration for events.
- Browse clubs, join / leave, view members, events and announcements.
- Student dashboard: my clubs, my events, personalized recommendations.
- Organizer dashboard: create events, per-event participant lists, participation
  analytics, and campus-wide insights.
