<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin.php';
if (!empty($_SESSION[ADMIN_SESSION_KEY])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $csrfOk = isset($_POST['csrf']) && is_string($_POST['csrf']) && isset($_SESSION['login_csrf']) && hash_equals($_SESSION['login_csrf'], $_POST['csrf']);
    if (!$csrfOk) {
        $error = 'Your session expired. Refresh and try again.';
    } elseif (!admin_configured()) {
        $error = 'Admin credentials are not configured. Follow ADMIN-SETUP.md.';
    } elseif (hash_equals((string)env('ADMIN_USERNAME',''), $username) && password_verify($password, (string)env('ADMIN_PASSWORD_HASH',''))) {
        session_regenerate_id(true);
        $_SESSION[ADMIN_SESSION_KEY] = true;
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        unset($_SESSION['login_csrf']);
        header('Location: index.php'); exit;
    } else {
        usleep(350000);
        $error = 'Incorrect username or password.';
    }
}
$_SESSION['login_csrf'] = bin2hex(random_bytes(32));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Sign In | Jun's Cut</title><link rel="stylesheet" href="admin.css"></head>
<body class="login-page"><main class="login-card"><p class="eyebrow">JUN'S CUT · PRIVATE AREA</p><h1>Admin sign in</h1><p class="muted">Manage bookings and customer messages.</p>
<?php if ($error !== ''): ?><div class="alert"><?=admin_e($error)?></div><?php endif; ?>
<form method="post" autocomplete="on"><input type="hidden" name="csrf" value="<?=admin_e($_SESSION['login_csrf'])?>"><label>Username<input name="username" autocomplete="username" required maxlength="100"></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="btn primary" type="submit">Log In</button></form><a class="back" href="../index.php">← Back to website</a></main></body></html>
