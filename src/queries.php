<?php

require_once __DIR__ . '/db.php';

/* ============================================================
 *  SIMPLE / SUPPORTING QUERIES
 * ============================================================ */

function all_categories(): array
{
    return q('SELECT * FROM category ORDER BY name');
}

/** Upcoming events with club/venue/category info and live registration counts. */
function list_events(?int $categoryId = null, string $search = ''): array
{
    $sql = "
        SELECT e.*, c.name AS club_name, v.name AS venue_name, cat.name AS category_name,
               (SELECT COUNT(*) FROM registration r
                 WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS registered_count
        FROM event e
        JOIN club c     ON c.club_id     = e.club_id
        JOIN venue v    ON v.venue_id    = e.venue_id
        JOIN category cat ON cat.category_id = e.category_id
        WHERE e.status = 'scheduled'
    ";
    $params = [];
    if ($categoryId) {
        $sql .= ' AND e.category_id = :cat';
        $params['cat'] = $categoryId;
    }
    if ($search !== '') {
        $sql .= ' AND (e.title LIKE :s OR e.description LIKE :s)';
        $params['s'] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY e.event_date, e.start_time';
    return q($sql, $params);
}

function get_event(int $eventId): ?array
{
    return q1("
        SELECT e.*, c.name AS club_name, v.name AS venue_name, v.building, v.capacity AS venue_capacity,
               cat.name AS category_name,
               (SELECT COUNT(*) FROM registration r
                 WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS registered_count
        FROM event e
        JOIN club c       ON c.club_id     = e.club_id
        JOIN venue v      ON v.venue_id    = e.venue_id
        JOIN category cat ON cat.category_id = e.category_id
        WHERE e.event_id = ?
    ", [$eventId]);
}

function is_registered(int $studentId, int $eventId): bool
{
    return (bool)q1(
        "SELECT 1 FROM registration WHERE student_id = ? AND event_id = ? AND status <> 'cancelled'",
        [$studentId, $eventId]
    );
}

function register_for_event(int $studentId, int $eventId): void
{
    exec_sql(
        "INSERT INTO registration (student_id, event_id, status) VALUES (?, ?, 'registered')
         ON DUPLICATE KEY UPDATE status = 'registered'",
        [$studentId, $eventId]
    );
}

function cancel_registration(int $studentId, int $eventId): void
{
    exec_sql(
        "UPDATE registration SET status = 'cancelled' WHERE student_id = ? AND event_id = ?",
        [$studentId, $eventId]
    );
}

/** Clubs with member counts, plus whether the given student is a member. */
function list_clubs(?int $studentId = null): array
{
    return q("
        SELECT c.*, cat.name AS category_name,
               (SELECT COUNT(*) FROM membership m WHERE m.club_id = c.club_id) AS member_count,
               EXISTS(SELECT 1 FROM membership m2
                       WHERE m2.club_id = c.club_id AND m2.student_id = :sid) AS is_member
        FROM club c
        JOIN category cat ON cat.category_id = c.category_id
        ORDER BY c.name
    ", ['sid' => $studentId ?? 0]);
}

function get_club(int $clubId): ?array
{
    return q1("
        SELECT c.*, cat.name AS category_name,
               (SELECT COUNT(*) FROM membership m WHERE m.club_id = c.club_id) AS member_count
        FROM club c
        JOIN category cat ON cat.category_id = c.category_id
        WHERE c.club_id = ?
    ", [$clubId]);
}

function club_members(int $clubId): array
{
    return q("
        SELECT s.student_id, s.full_name, s.major, m.role, m.joined_at
        FROM membership m
        JOIN student s ON s.student_id = m.student_id
        WHERE m.club_id = ?
        ORDER BY (m.role = 'organizer') DESC, s.full_name
    ", [$clubId]);
}

function club_events(int $clubId): array
{
    return q("
        SELECT e.*, v.name AS venue_name,
               (SELECT COUNT(*) FROM registration r
                 WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS registered_count
        FROM event e
        JOIN venue v ON v.venue_id = e.venue_id
        WHERE e.club_id = ?
        ORDER BY e.event_date DESC
    ", [$clubId]);
}

function club_announcements(int $clubId): array
{
    return q('SELECT * FROM announcement WHERE club_id = ? ORDER BY posted_at DESC', [$clubId]);
}

function is_member(int $studentId, int $clubId): bool
{
    return (bool)q1('SELECT 1 FROM membership WHERE student_id = ? AND club_id = ?', [$studentId, $clubId]);
}

function join_club(int $studentId, int $clubId): void
{
    exec_sql(
        "INSERT IGNORE INTO membership (student_id, club_id, role) VALUES (?, ?, 'member')",
        [$studentId, $clubId]
    );
}

function leave_club(int $studentId, int $clubId): void
{
    exec_sql('DELETE FROM membership WHERE student_id = ? AND club_id = ?', [$studentId, $clubId]);
}

/** Clubs a student belongs to (with their role). */
function student_clubs(int $studentId): array
{
    return q("
        SELECT c.*, cat.name AS category_name, m.role
        FROM membership m
        JOIN club c       ON c.club_id = m.club_id
        JOIN category cat ON cat.category_id = c.category_id
        WHERE m.student_id = ?
        ORDER BY c.name
    ", [$studentId]);
}

/** Events a student has registered for (upcoming + past). */
function student_registrations(int $studentId): array
{
    return q("
        SELECT e.*, c.name AS club_name, v.name AS venue_name, r.status AS reg_status
        FROM registration r
        JOIN event e  ON e.event_id = r.event_id
        JOIN club c   ON c.club_id  = e.club_id
        JOIN venue v  ON v.venue_id = e.venue_id
        WHERE r.student_id = ? AND r.status <> 'cancelled'
        ORDER BY e.event_date DESC
    ", [$studentId]);
}

function create_event(int $clubId, int $venueId, int $categoryId, string $title, string $desc, string $date, string $time, int $capacity): int
{
    exec_sql("
        INSERT INTO event (club_id, venue_id, category_id, title, description, event_date, start_time, capacity)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ", [$clubId, $venueId, $categoryId, $title, $desc, $date, $time, $capacity]);
    return (int)db()->lastInsertId();
}

function all_venues(): array
{
    return q('SELECT * FROM venue ORDER BY name');
}

/** Update an event's lifecycle status (scheduled / cancelled / completed). */
function set_event_status(int $eventId, string $status): void
{
    exec_sql('UPDATE event SET status = ? WHERE event_id = ?', [$status, $eventId]);
}

/** Mark a participant as attended / registered for an event. */
function set_attendance(int $eventId, int $studentId, string $status): void
{
    exec_sql(
        'UPDATE registration SET status = ? WHERE event_id = ? AND student_id = ?',
        [$status, $eventId, $studentId]
    );
}

/** The club that owns a given event (used for authorization checks). */
function event_club_id(int $eventId): ?int
{
    $row = q1('SELECT club_id FROM event WHERE event_id = ?', [$eventId]);
    return $row ? (int)$row['club_id'] : null;
}

/** Post an announcement for a club. */
function create_announcement(int $clubId, string $title, string $body): void
{
    exec_sql(
        'INSERT INTO announcement (club_id, title, body) VALUES (?, ?, ?)',
        [$clubId, $title, $body]
    );
}

/** Update the logged-in student's profile fields. */
function update_profile(int $studentId, string $fullName, string $major, int $year): void
{
    exec_sql(
        'UPDATE student SET full_name = ?, major = ?, year = ? WHERE student_id = ?',
        [$fullName, $major, $year, $studentId]
    );
}

/** Aggregate stats for a student's profile page. */
function student_stats(int $studentId): array
{
    return q1("
        SELECT
            (SELECT COUNT(*) FROM membership   m WHERE m.student_id = :s1) AS clubs_joined,
            (SELECT COUNT(*) FROM registration r WHERE r.student_id = :s2 AND r.status <> 'cancelled') AS events_registered,
            (SELECT COUNT(*) FROM registration r WHERE r.student_id = :s3 AND r.status = 'attended')   AS events_attended
    ", ['s1' => $studentId, 's2' => $studentId, 's3' => $studentId])
        ?? ['clubs_joined' => 0, 'events_registered' => 0, 'events_attended' => 0];
}

/** Participant list for one event (organizer view). */
function event_participants(int $eventId): array
{
    return q("
        SELECT s.student_id, s.full_name, s.email, s.major, r.status, r.registered_at
        FROM registration r
        JOIN student s ON s.student_id = r.student_id
        WHERE r.event_id = ?
        ORDER BY FIELD(r.status,'attended','registered','cancelled'), s.full_name
    ", [$eventId]);
}


/* ============================================================
 *  ADVANCED SQL QUERIES (graded — 5 sophisticated queries)
 * ============================================================ */

/**
 * ADVANCED QUERY #1 — Most popular clubs.
 * GROUP BY + COUNT + HAVING: clubs ranked by member count,
 * keeping only clubs that have at least 3 members.
 * Used on: Home page ("Popular Clubs") and Clubs page.
 */
function q_popular_clubs(int $limit = 5): array
{
    return q("
        SELECT c.club_id, c.name, cat.name AS category_name,
               COUNT(m.student_id) AS member_count
        FROM club c
        JOIN category cat   ON cat.category_id = c.category_id
        LEFT JOIN membership m ON m.club_id = c.club_id
        GROUP BY c.club_id, c.name, cat.name
        HAVING COUNT(m.student_id) >= 3
        ORDER BY member_count DESC, c.name
        LIMIT $limit
    ");
}

/**
 * ADVANCED QUERY #2 — Per-event participation analytics for a club.
 * Aggregation with conditional COUNT (CASE) + GROUP BY, computing a
 * fill-rate (registrations vs. capacity) for each event of a club.
 * Used on: Organizer dashboard ("Participation analytics").
 */
function q_club_event_analytics(int $clubId): array
{
    return q("
        SELECT e.event_id, e.title, e.event_date, e.capacity, e.status,
               COUNT(CASE WHEN r.status <> 'cancelled' THEN 1 END)        AS total_registered,
               COUNT(CASE WHEN r.status = 'attended'  THEN 1 END)         AS total_attended,
               ROUND(100.0 * COUNT(CASE WHEN r.status <> 'cancelled' THEN 1 END) / e.capacity, 1)
                                                                          AS fill_rate_pct
        FROM event e
        LEFT JOIN registration r ON r.event_id = e.event_id
        WHERE e.club_id = ?
        GROUP BY e.event_id, e.title, e.event_date, e.capacity, e.status
        ORDER BY e.event_date DESC
    ", [$clubId]);
}

/**
 * ADVANCED QUERY #3 — Personalized event recommendations.
 * Nested subqueries: upcoming events whose category matches a category
 * of a club the student belongs to, EXCLUDING events they already
 * signed up for (NOT IN).
 * Used on: Student dashboard ("Recommended for you").
 */
function q_recommended_events(int $studentId, int $limit = 5): array
{
    return q("
        SELECT e.event_id, e.title, e.event_date, e.start_time,
               c.name AS club_name, cat.name AS category_name
        FROM event e
        JOIN club c       ON c.club_id = e.club_id
        JOIN category cat ON cat.category_id = e.category_id
        WHERE e.status = 'scheduled'
          AND e.category_id IN (
                SELECT c2.category_id
                FROM membership m
                JOIN club c2 ON c2.club_id = m.club_id
                WHERE m.student_id = :sid1
          )
          AND e.event_id NOT IN (
                SELECT r.event_id FROM registration r
                WHERE r.student_id = :sid2 AND r.status <> 'cancelled'
          )
        ORDER BY e.event_date
        LIMIT $limit
    ", ['sid1' => $studentId, 'sid2' => $studentId]);
}

/**
 * ADVANCED QUERY #4 — Clubs that have never organized an event.
 * Correlated subquery with NOT EXISTS.
 * Used on: Organizer/admin insights ("Clubs with no events yet").
 */
function q_clubs_without_events(): array
{
    return q("
        SELECT c.club_id, c.name, cat.name AS category_name, c.founded_date
        FROM club c
        JOIN category cat ON cat.category_id = c.category_id
        WHERE NOT EXISTS (
            SELECT 1 FROM event e WHERE e.club_id = c.club_id
        )
        ORDER BY c.name
    ");
}

/**
 * ADVANCED QUERY #5 — Most active students leaderboard.
 * GROUP BY + HAVING + ORDER BY: students ranked by number of events
 * actually attended, keeping only those who attended at least one.
 * Used on: Home / dashboard ("Top participants").
 */
function q_active_students_leaderboard(int $limit = 5): array
{
    return q("
        SELECT s.student_id, s.full_name, s.major,
               COUNT(r.event_id) AS events_attended
        FROM student s
        JOIN registration r ON r.student_id = s.student_id
        WHERE r.status = 'attended'
        GROUP BY s.student_id, s.full_name, s.major
        HAVING COUNT(r.event_id) >= 1
        ORDER BY events_attended DESC, s.full_name
        LIMIT $limit
    ");
}
