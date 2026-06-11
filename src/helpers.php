<?php

/** HTML-escape a value for safe output. */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Build a URL to a page handled by the front controller. */
function url(string $page, array $params = []): string
{
    $params = array_merge(['p' => $page], $params);
    return 'index.php?' . http_build_query($params);
}

/** Redirect to a page and stop execution. */
function redirect(string $page, array $params = []): void
{
    header('Location: ' . url($page, $params));
    exit;
}

/** Store a one-time flash message. */
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['msg' => $message, 'type' => $type];
}

/** Pull and clear all flash messages. */
function take_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/** Format a Y-m-d date nicely. */
function fmt_date(?string $date): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    return $ts ? date('M j, Y', $ts) : $date;
}

/** Format a HH:MM:SS time as HH:MM. */
function fmt_time(?string $time): string
{
    if (!$time) return '';
    $ts = strtotime($time);
    return $ts ? date('H:i', $ts) : $time;
}
