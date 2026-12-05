<?php
declare(strict_types=1);

/**
 * Jun's Cut — admin panel (single entry point).
 *
 * This folder's NAME is the secret part of the address. It must match ADMIN_SLUG in
 * C:\xampp\junscut-private\.env, otherwise the server answers "404 Not Found".
 * All logic lives in the private folder (outside htdocs); this file only wires it together.
 */

define('JUNSCUT_ADMIN', true);
$PRIVATE = 'C:/xampp/junscut-private';          // same private folder book.php and contact.php use

require_once $PRIVATE . '/src/bootstrap.php';
require_once $PRIVATE . '/src/admin/auth.php';
require_once $PRIVATE . '/src/admin/schema.php';
require_once $PRIVATE . '/src/admin/data.php';
require_once $PRIVATE . '/src/admin/helpers.php';

admin_require_secret_url(__DIR__);              // wrong address => plain 404
admin_start_session(__DIR__);

function admin_fail_page(string $message): never
{
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Admin error</title>'
       . '<body style="font-family:sans-serif;max-width:560px;margin:15vh auto;padding:0 20px"><h1>Admin panel unavailable</h1><p>'
       . e($message) . '</p></body>';
    exit;
}

function admin_redirect(string $queryString = ''): never
{
    // Only whitelisted keys survive, so a tampered "back" value can never send the admin elsewhere.
    parse_str($queryString, $in);
    $ok = [];
    foreach (['p', 'id', 'status', 'q', 'from', 'to', 'sort', 'page'] as $k) {
        if (isset($in[$k]) && is_string($in[$k])) {
            $ok[$k] = $in[$k];
        }
    }
    if (!in_array($ok['p'] ?? '', ['dashboard', 'bookings', 'booking', 'contacts', 'contact'], true)) {
        $ok = ['p' => 'dashboard'];
    }
    header('Location: ' . admin_url($ok), true, 303);
    exit;
}

try {
    $db = db();
    $db->query("SET time_zone = '+08:00'");     // the shop's time zone, so "today" and timestamps agree
    if (!isset($_SESSION['schema']) || !is_array($_SESSION['schema'])) {
        $_SESSION['schema'] = admin_ensure_schema($db);
    }
    $S = $_SESSION['schema'];
    $catalog = load_service_catalog(dirname(__DIR__) . '/assets/js/services-data.js');
    $user = admin_user();

    // ------------------------------------------------------------------ POST (all changes)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = post_str('action');

        if (!csrf_valid($_POST['csrf_token'] ?? null)) {
            if ($action === 'login' || !$user) {
                $error = 'Your session expired. Please sign in again.';
                $username = '';
                http_response_code(400);
                include $PRIVATE . '/src/admin/views/login.php';
                exit;
            }
            admin_flash('error', 'That form expired. Please try again.');
            admin_redirect('p=dashboard');
        }

        if ($action === 'login' && !$user) {
            $username = post_str('username');
            $pw = is_string($_POST['password'] ?? null) ? (string)$_POST['password'] : '';
            $error = admin_attempt_login($db, $username, $pw);
            if ($error === null) {
                header('Location: index.php', true, 303);
                exit;
            }
            http_response_code(str_starts_with($error, 'Too many') ? 429 : 200);
            include $PRIVATE . '/src/admin/views/login.php';
            exit;
        }

        if (!$user) {
            header('Location: index.php', true, 303);
            exit;
        }

        $back = post_str('back');
        $id   = (int)post_str('id');

        switch ($action) {
            case 'logout':
                admin_logout();
                header('Location: index.php', true, 303);
                exit;

            case 'booking_status':
                $status = post_str('status');
                $res = booking_change_status(
                    $db, $S, $id, $status, $user,
                    mb_substr(post_str('internal_note', true), 0, 600),
                    mb_substr(post_str('customer_message', true), 0, 600),
                    post_str('notify') === '1'
                );
                if (!$res['ok']) {
                    admin_flash('error', (string)$res['error']);
                } else {
                    $msg = "Booking #$id is now $status.";
                    if ($res['emailed'] === true) {
                        $msg .= ' The customer was emailed.';
                    } elseif ($res['emailed'] === false) {
                        $msg .= ' The email to the customer could NOT be sent. Please contact them by phone or email.';
                    }
                    admin_flash($res['emailed'] === false ? 'warn' : 'ok', $msg);
                }
                admin_redirect($back !== '' ? $back : 'p=booking&id=' . $id);

            case 'booking_note':
                booking_save_note($db, $S, $id, mb_substr(post_str('note', true), 0, 1000));
                admin_flash('ok', 'Note saved.');
                admin_redirect('p=booking&id=' . $id);

            case 'contact_status':
                $ok = contact_set_status($db, $S, $id, post_str('status'));
                admin_flash($ok ? 'ok' : 'error', $ok ? 'Message updated.' : 'Unknown status.');
                admin_redirect('p=contact&id=' . $id);

            case 'contact_note':
                contact_save_note($db, $S, $id, mb_substr(post_str('note', true), 0, 1000));
                admin_flash('ok', 'Note saved.');
                admin_redirect('p=contact&id=' . $id);

            default:
                admin_redirect('p=dashboard');
        }
    }

    // ------------------------------------------------------------------ GET: not signed in => login form
    if (!$user) {
        $error = null;
        $username = '';
        include $PRIVATE . '/src/admin/views/login.php';
        exit;
    }

    // ------------------------------------------------------------------ GET: pages
    $page = max(1, (int)get_str('page'));
    $bookingCounts = booking_counts($db);
    $contactCounts = contact_counts($db);
    $nav = ['active' => 'dashboard', 'pending' => $bookingCounts['Pending'], 'unread' => $contactCounts['New']];
    $flash = admin_take_flash();
    $adminUser = $user;
    $p = get_str('p') ?: 'dashboard';

    switch ($p) {
        case 'bookings':
            $filters = [
                'status' => in_array(get_str('status'), BOOKING_STATUSES, true) ? get_str('status') : '',
                'q'      => mb_substr(get_str('q'), 0, 100),
                'from'   => get_date('from'),
                'to'     => get_date('to'),
                'sort'   => in_array(get_str('sort'), ['new', 'date', 'datedesc'], true) ? get_str('sort') : 'new',
            ];
            $list   = bookings_list($db, $S, $filters, $page);
            $counts = $bookingCounts;
            $view = 'bookings'; $title = 'Bookings'; $nav['active'] = 'bookings';
            break;

        case 'booking':
            $b = ctype_digit(get_str('id')) ? booking_get($db, $S, (int)get_str('id')) : null;
            if (!$b) {
                admin_flash('error', 'That booking was not found.');
                admin_redirect('p=bookings');
            }
            $history   = booking_history($db, (int)$b['id']);
            $conflicts = booking_conflicts($db, $S, $b);
            $view = 'booking'; $title = 'Booking #' . (int)$b['id']; $nav['active'] = 'bookings';
            break;

        case 'contacts':
            $filters = [
                'status' => in_array(get_str('status'), CONTACT_STATUSES, true) ? get_str('status') : '',
                'q'      => mb_substr(get_str('q'), 0, 100),
            ];
            $list   = contacts_list($db, $S, $filters, $page);
            $counts = $contactCounts;
            $view = 'contacts'; $title = 'Messages'; $nav['active'] = 'contacts';
            break;

        case 'contact':
            $m = ctype_digit(get_str('id')) ? contact_get($db, $S, (int)get_str('id')) : null;
            if (!$m) {
                admin_flash('error', 'That message was not found.');
                admin_redirect('p=contacts');
            }
            if ($m['status'] === 'New') {                  // opening a message marks it as read
                contact_set_status($db, $S, (int)$m['id'], 'Read');
                $m['status'] = 'Read';
                $nav['unread'] = max(0, $nav['unread'] - 1);
            }
            $view = 'contact'; $title = 'Message from ' . $m['full_name']; $nav['active'] = 'contacts';
            break;

        case 'export':
            $filters = [
                'status' => in_array(get_str('status'), BOOKING_STATUSES, true) ? get_str('status') : '',
                'q'      => mb_substr(get_str('q'), 0, 100),
                'from'   => get_date('from'),
                'to'     => get_date('to'),
                'sort'   => in_array(get_str('sort'), ['new', 'date', 'datedesc'], true) ? get_str('sort') : 'date',
            ];
            $rows = bookings_export($db, $S, $filters);
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="bookings-' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");                  // so Excel opens the file as UTF-8
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Service', 'Date', 'Time', 'Status', 'Customer notes', 'Staff note', 'Requested at'], ',', '"', '\\');
            foreach ($rows as $r) {
                fputcsv($out, array_map('csv_safe', [
                    (string)$r['id'], (string)$r['full_name'], (string)$r['phone_number'], (string)$r['email'], (string)$r['service_type'],
                    (string)$r['preferred_date'], fmt_time((string)$r['preferred_time']), (string)$r['status'],
                    (string)$r['special_request'], (string)$r['admin_note'], (string)$r['created_at'],
                ]), ',', '"', '\\');
            }
            fclose($out);
            exit;

        default:
            $d = dashboard_data($db, $S, new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')));
            $view = 'dashboard'; $title = 'Dashboard';
    }

    include $PRIVATE . '/src/admin/views/layout.php';

} catch (Throwable $ex) {
    app_log('Admin error: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    admin_fail_page($ex instanceof RuntimeException ? $ex->getMessage() : 'Something went wrong. The details were written to the private log.');
}
