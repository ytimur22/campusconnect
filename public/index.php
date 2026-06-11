<?php
session_start();

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/queries.php';

$page   = $_GET['p']      ?? 'home';
$action = $_POST['action'] ?? null;

/* ---------------- POST actions ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'login':
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            if (attempt_login($email, $pass)) {
                flash('Welcome back, ' . e(current_user()['full_name']) . '!');
                redirect('dashboard');
            }
            flash('Invalid email or password.', 'danger');
            redirect('login');

        case 'register':
            $name  = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $major = trim($_POST['major'] ?? '');
            $year  = (int)($_POST['year'] ?? 1);
            if ($name === '' || $email === '' || strlen($pass) < 6) {
                flash('Please fill all fields (password min 6 chars).', 'danger');
                redirect('register');
            }
            if (q1('SELECT 1 FROM student WHERE email = ?', [$email])) {
                flash('That email is already registered.', 'danger');
                redirect('register');
            }
            exec_sql(
                'INSERT INTO student (full_name, email, password_hash, major, year) VALUES (?,?,?,?,?)',
                [$name, $email, password_hash($pass, PASSWORD_BCRYPT), $major, $year]
            );
            attempt_login($email, $pass);
            flash('Account created. Welcome to CampusConnect!');
            redirect('dashboard');

        case 'logout':
            logout();
            redirect('home');

        case 'register_event':
            require_login();
            register_for_event((int)current_user()['student_id'], (int)$_POST['event_id']);
            flash('You are registered for the event.');
            redirect('event', ['id' => (int)$_POST['event_id']]);

        case 'cancel_event':
            require_login();
            cancel_registration((int)current_user()['student_id'], (int)$_POST['event_id']);
            flash('Registration cancelled.', 'warning');
            redirect('event', ['id' => (int)$_POST['event_id']]);

        case 'join_club':
            require_login();
            join_club((int)current_user()['student_id'], (int)$_POST['club_id']);
            flash('You joined the club!');
            redirect('club', ['id' => (int)$_POST['club_id']]);

        case 'leave_club':
            require_login();
            leave_club((int)current_user()['student_id'], (int)$_POST['club_id']);
            flash('You left the club.', 'warning');
            redirect('club', ['id' => (int)$_POST['club_id']]);

        case 'create_event':
            require_login();
            $sid    = (int)current_user()['student_id'];
            $clubId = (int)$_POST['club_id'];
            if (!is_organizer_of($sid, $clubId)) {
                flash('You are not an organizer of this club.', 'danger');
                redirect('organizer');
            }
            create_event(
                $clubId,
                (int)$_POST['venue_id'],
                (int)$_POST['category_id'],
                trim($_POST['title']),
                trim($_POST['description']),
                $_POST['event_date'],
                $_POST['start_time'],
                (int)$_POST['capacity']
            );
            flash('Event created successfully.');
            redirect('organizer', ['club_id' => $clubId]);
    }
}

/* ---------------- Page rendering ---------------- */
$views = [
    'home', 'login', 'register', 'events', 'event',
    'clubs', 'club', 'dashboard', 'organizer',
];
if (!in_array($page, $views, true)) {
    $page = 'home';
}

$viewFile = __DIR__ . '/../views/' . $page . '.php';

ob_start();
require $viewFile;
$content = ob_get_clean();

require __DIR__ . '/../views/layout.php';
