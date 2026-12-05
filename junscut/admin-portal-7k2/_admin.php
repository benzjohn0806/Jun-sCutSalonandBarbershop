<?php
declare(strict_types=1);
require_once 'C:/xampp/junscut-private/src/bootstrap.php';

const ADMIN_SESSION_KEY = 'junscut_admin_authenticated';

function admin_configured(): bool {
    return (string)env('ADMIN_USERNAME', '') !== ''
        && (string)env('ADMIN_PASSWORD_HASH', '') !== ''
        && password_get_info((string)env('ADMIN_PASSWORD_HASH', ''))['algo'] !== null;
}
function admin_require_login(): void {
    if (empty($_SESSION[ADMIN_SESSION_KEY])) {
        header('Location: login.php');
        exit;
    }
}
function admin_csrf(): string {
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['admin_csrf'];
}
function admin_valid_csrf(): bool {
    return isset($_POST['admin_csrf'], $_SESSION['admin_csrf'])
        && is_string($_POST['admin_csrf'])
        && hash_equals($_SESSION['admin_csrf'], $_POST['admin_csrf']);
}
function admin_columns(mysqli $db, string $table): array {
    $allowed = ['booking_appointments', 'contact_messages'];
    if (!in_array($table, $allowed, true)) throw new RuntimeException('Unknown table');
    $out = [];
    $res = $db->query("SHOW COLUMNS FROM `$table`");
    while ($r = $res->fetch_assoc()) $out[$r['Field']] = $r;
    return $out;
}
function admin_primary_key(array $columns): string {
    foreach ($columns as $name => $meta) if (($meta['Key'] ?? '') === 'PRI') return $name;
    foreach (['id','appointment_id','booking_id','message_id','contact_id'] as $candidate) {
        if (isset($columns[$candidate])) return $candidate;
    }
    throw new RuntimeException('Could not identify the table primary key.');
}
function admin_e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function admin_date($v): string {
    if (!$v) return '—';
    try { return (new DateTimeImmutable((string)$v))->format('M j, Y g:i A'); }
    catch (Throwable $e) { return (string)$v; }
}
