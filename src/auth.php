<?php

require_once __DIR__ . '/db.php';

/** The currently logged-in student row, or null. */
function current_user(): ?array
{
    if (empty($_SESSION['student_id'])) {
        return null;
    }
    return q1('SELECT * FROM student WHERE student_id = ?', [$_SESSION['student_id']]);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['student_id']);
}

/** Redirect to login unless authenticated. */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('Please log in to continue.', 'warning');
        redirect('login');
    }
}

/** Attempt to log a student in. Returns true on success. */
function attempt_login(string $email, string $password): bool
{
    $u = q1('SELECT * FROM student WHERE email = ?', [$email]);
    if ($u && password_verify($password, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['student_id'] = (int)$u['student_id'];
        return true;
    }
    return false;
}

function logout(): void
{
    $_SESSION = [];
    session_destroy();
}

/** Club IDs where the given student is an organizer. */
function organizer_club_ids(int $studentId): array
{
    $rows = q(
        "SELECT club_id FROM membership WHERE student_id = ? AND role = 'organizer'",
        [$studentId]
    );
    return array_map(fn($r) => (int)$r['club_id'], $rows);
}

/** Is the student an organizer of this specific club? */
function is_organizer_of(int $studentId, int $clubId): bool
{
    return (bool)q1(
        "SELECT 1 FROM membership WHERE student_id = ? AND club_id = ? AND role = 'organizer'",
        [$studentId, $clubId]
    );
}
