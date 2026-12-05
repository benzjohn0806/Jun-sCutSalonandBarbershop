<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin.php';
admin_require_login();

$db = null; $fatal = ''; $notice = ''; $tab = isset($_GET['tab']) && is_string($_GET['tab']) ? $_GET['tab'] : 'overview';
if (!in_array($tab, ['overview','bookings','contacts'], true)) $tab = 'overview';
try { $db = db(); } catch (Throwable $e) { $fatal = 'Could not connect to the database. Check the private .env configuration.'; app_log('Admin DB connection failed: '.$e->getMessage()); }

if ($db && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_valid_csrf()) {
        $notice = 'Security token expired. Refresh the page and try again.';
    } else {
        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
        try {
            if ($action === 'booking_status') {
                $cols = admin_columns($db, 'booking_appointments');
                $pk = admin_primary_key($cols);
                if (!isset($cols['status'])) throw new RuntimeException('Booking table has no status column.');
                $id = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
                $status = is_string($_POST['status'] ?? null) ? trim($_POST['status']) : '';
                $allowed = ['Pending','Pre-Approved','Approved','Rejected','Cancelled','Completed'];
                if (!$id || !in_array($status, $allowed, true)) throw new RuntimeException('Invalid booking update.');
                $stmt = $db->prepare("UPDATE `booking_appointments` SET `status` = ? WHERE `$pk` = ?");
                $stmt->bind_param('si', $status, $id); $stmt->execute(); $stmt->close();
                $notice = 'Booking #'.$id.' updated to '.$status.'.';
                $tab = 'bookings';
            } elseif ($action === 'contact_read') {
                $cols = admin_columns($db, 'contact_messages');
                $pk = admin_primary_key($cols);
                $readCol = null;
                foreach (['is_read','read_status'] as $candidate) if (isset($cols[$candidate])) { $readCol = $candidate; break; }
                if (!$readCol) throw new RuntimeException('Your contact table has no read-status column, so this action is not available.');
                $id = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
                if (!$id) throw new RuntimeException('Invalid contact record.');
                if ($readCol === 'is_read') {
                    $stmt = $db->prepare("UPDATE `contact_messages` SET `is_read` = 1 WHERE `$pk` = ?");
                    $stmt->bind_param('i', $id);
                } else {
                    $value = 'Read';
                    $stmt = $db->prepare("UPDATE `contact_messages` SET `$readCol` = ? WHERE `$pk` = ?");
                    $stmt->bind_param('si', $value, $id);
                }
                $stmt->execute(); $stmt->close();
                $notice = 'Contact message #'.$id.' marked as read.'; $tab = 'contacts';
            }
        } catch (Throwable $e) {
            app_log('Admin action failed: '.$e->getMessage());
            $notice = 'Could not complete that action. Check that your database status column supports the selected status.';
        }
    }
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$bookings=[]; $contacts=[]; $counts=['total'=>0,'pending'=>0,'preapproved'=>0,'approved'=>0,'contacts'=>0]; $bookCols=[]; $contactCols=[]; $bookPk='id'; $contactPk='id'; $hasContactRead=false;
if ($db && !$fatal) {
    try {
        $bookCols = admin_columns($db,'booking_appointments'); $bookPk = admin_primary_key($bookCols);
        $contactCols = admin_columns($db,'contact_messages'); $contactPk = admin_primary_key($contactCols);
        $r=$db->query("SELECT COUNT(*) c FROM booking_appointments"); $counts['total']=(int)$r->fetch_assoc()['c'];
        if (isset($bookCols['status'])) {
            $r=$db->query("SELECT LOWER(status) s, COUNT(*) c FROM booking_appointments GROUP BY LOWER(status)");
            while($x=$r->fetch_assoc()) {
                if (in_array($x['s'],['pending','pre-approval','pre approval'],true)) $counts['pending'] += (int)$x['c'];
                if (in_array($x['s'],['pre-approved','preapproved','pre approved'],true)) $counts['preapproved'] += (int)$x['c'];
                if (in_array($x['s'],['approved','confirmed'],true)) $counts['approved'] += (int)$x['c'];
            }
        }
        $r=$db->query("SELECT COUNT(*) c FROM contact_messages"); $counts['contacts']=(int)$r->fetch_assoc()['c'];
        $hasContactRead = isset($contactCols['is_read']) || isset($contactCols['read_status']);
        $bookings=$db->query("SELECT * FROM booking_appointments ORDER BY `$bookPk` DESC LIMIT 100")->fetch_all(MYSQLI_ASSOC);
        $contacts=$db->query("SELECT * FROM contact_messages ORDER BY `$contactPk` DESC LIMIT 100")->fetch_all(MYSQLI_ASSOC);
    } catch (Throwable $e) {
        app_log('Admin dashboard query failed: '.$e->getMessage());
        $fatal = 'The dashboard could not read one or more database tables. Confirm that booking_appointments and contact_messages exist and match the website form setup.';
    }
}
function first_value(array $row, array $names, string $fallback='—'): string {
    foreach ($names as $n) if (array_key_exists($n,$row) && $row[$n] !== null && $row[$n] !== '') return (string)$row[$n];
    return $fallback;
}
function status_class(string $s): string {
    $s=strtolower($s);
    if (in_array($s,['approved','confirmed','completed','read'],true)) return 'good';
    if (in_array($s,['rejected','cancelled','unread'],true)) return 'bad';
    if (str_contains($s,'pre')) return 'pre';
    return 'pending';
}
$csrf=admin_csrf();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Dashboard | Jun's Cut</title><link rel="stylesheet" href="admin.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">J</span><span>Jun's Cut <small>ADMIN PANEL</small></span></a><div class="top-actions"><a href="../index.php" target="_blank" rel="noopener">View website ↗</a><a class="logout" href="logout.php">Sign out</a></div></header>
<div class="layout"><aside class="sidebar"><p class="side-label">WORKSPACE</p>
<a class="<?= $tab==='overview'?'active':'' ?>" href="index.php">▦ &nbsp; Overview</a><a class="<?= $tab==='bookings'?'active':'' ?>" href="index.php?tab=bookings">▣ &nbsp; Bookings</a><a class="<?= $tab==='contacts'?'active':'' ?>" href="index.php?tab=contacts">✉ &nbsp; Contact messages</a>
<div class="sidebar-note"><span class="live-dot"></span> Connected to MySQL<br><small>Live database records</small></div></aside>
<main class="content"><div class="page-heading"><div><p class="eyebrow">SALON MANAGEMENT</p><h1><?= $tab==='overview'?'Overview':($tab==='bookings'?'Bookings':'Contact messages') ?></h1><p class="muted">Manage appointment requests and messages submitted through your website.</p></div><span class="today"><?=date('D, M j, Y')?></span></div>
<?php if($notice!==''): ?><div class="notice"><?=admin_e($notice)?></div><?php endif; ?>
<?php if($fatal!==''): ?><div class="alert"><?=admin_e($fatal)?></div><?php endif; ?>
<?php if($tab==='overview'): ?>
<div class="stats"><article class="stat"><span>Total bookings</span><strong><?=$counts['total']?></strong><small>All records in database</small></article><article class="stat"><span>Pending approval</span><strong><?=$counts['pending']?></strong><small>Awaiting a decision</small></article><article class="stat"><span>Pre-approved</span><strong><?=$counts['preapproved']?></strong><small>Pre-approval status</small></article><article class="stat"><span>Approved</span><strong><?=$counts['approved']?></strong><small>Approved or confirmed</small></article><article class="stat"><span>Contact messages</span><strong><?=$counts['contacts']?></strong><small>All saved messages</small></article></div>
<section class="panel"><div class="panel-head"><div><h2>Recent bookings</h2><p>Latest 8 records from booking_appointments</p></div><a class="text-link" href="index.php?tab=bookings">View all →</a></div><?php if(!$bookings): ?><p class="empty">No bookings have been submitted yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Customer</th><th>Service</th><th>Appointment</th><th>Status</th><th></th></tr></thead><tbody><?php foreach(array_slice($bookings,0,8) as $b): $st=first_value($b,['status'],'Pending'); ?><tr><td><strong><?=admin_e(first_value($b,['full_name','name']))?></strong><small><?=admin_e(first_value($b,['email']))?></small></td><td><?=admin_e(first_value($b,['service_type','service']))?></td><td><?=admin_e(first_value($b,['preferred_date','appointment_date','date']))?><small><?=admin_e(first_value($b,['preferred_time','appointment_time','time']))?></small></td><td><span class="status <?=status_class($st)?>"><?=admin_e($st)?></span></td><td><a class="text-link" href="index.php?tab=bookings">Manage</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<section class="panel"><div class="panel-head"><div><h2>Latest contact messages</h2><p>Latest 5 records from contact_messages</p></div><a class="text-link" href="index.php?tab=contacts">View all →</a></div><?php if(!$contacts): ?><p class="empty">No contact messages yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>From</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead><tbody><?php foreach(array_slice($contacts,0,5) as $c): ?><tr><td><strong><?=admin_e(first_value($c,['full_name','name']))?></strong><small><?=admin_e(first_value($c,['email']))?></small></td><td><?=admin_e(first_value($c,['subject']))?></td><td class="message-cell"><?=admin_e(first_value($c,['message']))?></td><td><?=admin_e(admin_date(first_value($c,['created_at','submitted_at','created','id'],'')))?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php elseif($tab==='bookings'): ?>
<section class="panel"><div class="panel-head"><div><h2>All bookings</h2><p>Showing up to the latest 100 database records.</p></div><span class="count-pill"><?=count($bookings)?> records</span></div>
<?php if(!$bookings): ?><p class="empty">No bookings found.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Customer details</th><th>Service</th><th>Appointment</th><th>Notes</th><th>Current status</th><th>Update status</th></tr></thead><tbody>
<?php foreach($bookings as $b): $id=(int)($b[$bookPk]??0); $st=first_value($b,['status'],'Pending'); ?><tr><td><strong><?=admin_e(first_value($b,['full_name','name']))?></strong><small><?=admin_e(first_value($b,['phone_number','phone']))?></small><small><?=admin_e(first_value($b,['email']))?></small><small>#<?=$id?></small></td><td><?=admin_e(first_value($b,['service_type','service']))?></td><td><?=admin_e(first_value($b,['preferred_date','appointment_date','date']))?><small><?=admin_e(first_value($b,['preferred_time','appointment_time','time']))?></small></td><td class="message-cell"><?=admin_e(first_value($b,['special_request','notes','message']))?></td><td><span class="status <?=status_class($st)?>"><?=admin_e($st)?></span></td><td><form class="status-form" method="post"><input type="hidden" name="admin_csrf" value="<?=admin_e($csrf)?>"><input type="hidden" name="action" value="booking_status"><input type="hidden" name="record_id" value="<?=$id?>"><select name="status" aria-label="New status for booking #<?=$id?>"><?php foreach(['Pending','Pre-Approved','Approved','Rejected','Cancelled','Completed'] as $opt): ?><option value="<?=admin_e($opt)?>" <?=$st===$opt?'selected':''?>><?=admin_e($opt)?></option><?php endforeach; ?></select><button class="btn small" type="submit">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php else: ?>
<section class="panel"><div class="panel-head"><div><h2>Contact inbox</h2><p>Messages submitted through contact.php, newest first.</p></div><span class="count-pill"><?=count($contacts)?> records</span></div>
<?php if(!$contacts): ?><p class="empty">No contact messages found.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Contact</th><th>Subject</th><th>Message</th><th>Submitted</th><?php if($hasContactRead): ?><th>Read status</th><?php endif; ?></tr></thead><tbody><?php foreach($contacts as $c): $id=(int)($c[$contactPk]??0); $read=first_value($c,['is_read','read_status','status'],''); ?><tr><td><strong><?=admin_e(first_value($c,['full_name','name']))?></strong><small><?=admin_e(first_value($c,['email']))?></small><small><?=admin_e(first_value($c,['phone']))?></small></td><td><?=admin_e(first_value($c,['subject']))?></td><td class="long-message"><?=nl2br(admin_e(first_value($c,['message'])))?></td><td><?=admin_e(admin_date(first_value($c,['created_at','submitted_at','created'],'')))?></td><?php if($hasContactRead): ?><td><span class="status <?=status_class($read)?>"><?=admin_e($read===''?'Unread':($read==='0'?'Unread':$read))?></span><?php if(strtolower($read)!=='read' && $read!=='1'): ?><form method="post" class="inline-form"><input type="hidden" name="admin_csrf" value="<?=admin_e($csrf)?>"><input type="hidden" name="action" value="contact_read"><input type="hidden" name="record_id" value="<?=$id?>"><button class="btn small" type="submit">Mark read</button></form><?php endif; ?></td><?php endif; ?></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php endif; ?>
<footer>Jun's Cut Salon and Barbershop · Admin area <span>Records are read directly from MySQL.</span></footer></main></div></body></html>
