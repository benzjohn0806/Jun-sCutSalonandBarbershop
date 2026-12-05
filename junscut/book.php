<?php
declare(strict_types=1);

/**
 * book.php — replaces book.php.
 * Same page, same design. Adds: server-side validation, MySQLi prepared INSERT,
 * CSRF protection, Post/Redirect/Get (refresh-safe) and a PENDING confirmation email.
 */

// Private files live outside htdocs (C:\xampp\junscut-private). Works for htdocs\junscut\ and htdocs\.
require_once 'C:/xampp/junscut-private/src/bootstrap.php';

// Services come from the same menu file the Services page uses (assets/js/services-data.js),
// so every service on the menu can be booked: option value => [name saved in the database, text in the dropdown].
$catalog  = load_service_catalog(__DIR__ . '/assets/js/services-data.js');
$SERVICES = [];
$SERVICE_GROUPS = [];                       // category name => list of option values (for <optgroup>)
if ($catalog['services']) {
    $catNames = [];
    foreach ($catalog['categories'] as $c) {
        $catNames[$c['id']] = $c['name'];
    }
    foreach ($catalog['services'] as $s) {
        $SERVICES[$s['id']] = [$s['name'], service_label($s)];
        $SERVICE_GROUPS[$catNames[$s['cat']] ?? 'Other'][] = $s['id'];
    }
} else {
    // Safety net: menu file missing or unreadable. Bookings keep working with the basics.
    $SERVICES = [
        'haircut-men'   => ['Hair Cut Men',   'Hair Cut Men - ₱120'],
        'haircut-women' => ['Hair Cut Women', 'Hair Cut Women - ₱150'],
        'hair-color'    => ['Hair Color',     'Hair Color - from ₱1,000'],
        'rebond'        => ['Rebond',         'Rebond - ₱1,200'],
        'classic-manicure' => ['Classic Manicure', 'Classic Manicure - ₱120'],
        'classic-pedicure' => ['Classic Pedicure', 'Classic Pedicure - ₱130'],
    ];
    $SERVICE_GROUPS['Services'] = array_keys($SERVICES);
}
$SERVICES['other'] = ['Other Service', 'Other Service'];

// Option value => label (opening hours 10:00 AM - 7:00 PM)
$TIMES = [
    '10:00' => '10:00 AM', '10:30' => '10:30 AM', '11:00' => '11:00 AM', '11:30' => '11:30 AM',
    '12:00' => '12:00 PM', '13:00' => '1:00 PM',  '13:30' => '1:30 PM',  '14:00' => '2:00 PM',
    '14:30' => '2:30 PM',  '15:00' => '3:00 PM',  '15:30' => '3:30 PM',  '16:00' => '4:00 PM',
    '16:30' => '4:30 PM',  '17:00' => '5:00 PM',  '17:30' => '5:30 PM',  '18:00' => '6:00 PM',
    '18:30' => '6:30 PM',  '19:00' => '7:00 PM',
];

// ---- One-time message left by the redirect after a successful submit ----
$flash = $_SESSION['booking_flash'] ?? null;
unset($_SESSION['booking_flash']);

$errors = [];
$old = ['fullName' => '', 'phone' => '', 'email' => '', 'service' => '', 'date' => '', 'time' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = post_str($field, $field === 'message');
    }
    $old['phone'] = preg_replace('/[\s\-().]/', '', $old['phone']) ?? '';

    $now   = new DateTimeImmutable('now', new DateTimeZone('Asia/Manila'));
    $today = $now->setTime(0, 0);

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form expired or was already submitted. Please check the details and try again.';
    } elseif (post_str('website') !== '') {
        $errors[] = 'We could not process this request. Please try again.';          // honeypot filled in
    } elseif (time() - (int)($_SESSION['last_booking_at'] ?? 0) < 15) {
        $errors[] = 'Please wait a few seconds before sending another booking request.';
    } else {
        // Full name
        if ($old['fullName'] === '') {
            $errors[] = 'Full Name is required.';
        } elseif (str_len($old['fullName']) < 2 || str_len($old['fullName']) > 100) {
            $errors[] = 'Full Name must be between 2 and 100 characters.';
        } elseif (!preg_match("/^\p{L}[\p{L}\s.'\-]*$/u", $old['fullName'])) {
            $errors[] = 'Full Name can only contain letters, spaces, apostrophes, periods and hyphens.';
        }

        // Normalize first (strip spaces/dashes/+, convert 63... to 09...)
            $old['phone'] = preg_replace('/\D/', '', $old['phone']);
            $old['phone'] = preg_replace('/^63/', '0', $old['phone']);

            // Phone (same rule as the on-page script: 11 digits, starts with 09)
                if ($old['phone'] === '') {
                    $errors[] = 'Phone Number is required.';
                        } elseif (!preg_match('/^09\d{9}$/', $old['phone'])) {
                    $errors[] = 'Phone Number must be exactly 11 digits and start with 09.';
                    }

        // Email — now required, because the confirmation email must go somewhere
        if ($old['email'] === '') {
            $errors[] = 'Email Address is required so we can send your booking details.';
        } elseif (str_len($old['email']) > 150 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address (maximum 150 characters).';
        }

        // Service (whitelist)
        if ($old['service'] === '' || !isset($SERVICES[$old['service']])) {
            $errors[] = 'Please select a service from the list.';
        }

        // Date
        $date = null;
        if ($old['date'] === '') {
            $errors[] = 'Please select a preferred date.';
        } else {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $old['date'], new DateTimeZone('Asia/Manila'));
            $dateErrs = DateTimeImmutable::getLastErrors();
            if ($date === false || ($dateErrs && ($dateErrs['warning_count'] || $dateErrs['error_count']))
                || $date->format('Y-m-d') !== $old['date']) {
                $date = null;
                $errors[] = 'Please enter a valid date.';
            } elseif ($date < $today) {
                $errors[] = 'Please select today or a future date.';
            } elseif ($date > $today->modify('+180 days')) {
                $errors[] = 'Bookings can only be made up to 6 months ahead.';
            }
        }

        // Time (whitelist, and not in the past if booking for today — same 30-min buffer as the page script)
        if ($old['time'] === '' || !isset($TIMES[$old['time']])) {
            $errors[] = 'Please select a preferred time from the list.';
        } elseif ($date !== null && $date == $today) {
            $slot = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $old['date'] . ' ' . $old['time'], new DateTimeZone('Asia/Manila'));
            if ($slot && $slot <= $now->modify('+30 minutes')) {
                $errors[] = 'That time has already passed or is too soon. Please choose a later time.';
            }
        }

        // Notes (optional)
        if (str_len($old['message']) > 1000) {
            $errors[] = 'Special Requests or Notes must be 1000 characters or fewer.';
        }
    }

    // ---- Everything valid: save, then email ----
    if (!$errors) {
        $serviceName = $SERVICES[$old['service']][0];
        $timeSql     = $old['time'] . ':00';
        $notes       = $old['message'] !== '' ? $old['message'] : null;

        try {
            $stmt = db()->prepare(
                "INSERT INTO booking_appointments
                    (full_name, phone_number, email, service_type, preferred_date, preferred_time, special_request, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')"
            );
            $stmt->bind_param('sssssss', $old['fullName'], $old['phone'], $old['email'], $serviceName, $old['date'], $timeSql, $notes);
            $stmt->execute();
            $appointmentId = (int)$stmt->insert_id;
            $stmt->close();
        } catch (Throwable $ex) {
            app_log('Booking INSERT failed: ' . $ex->getMessage());
            $appointmentId = 0;
            $errors[] = 'Sorry, we could not save your booking request right now. Please try again in a few minutes or call ' . SHOP_PHONE . '.';
        }

        if ($appointmentId > 0) {
            // The row is saved. From here on we never insert again, whatever happens with the email.
            $emailSent = send_booking_confirmation([
                'id'         => $appointmentId,
                'name'       => $old['fullName'],
                'email'      => $old['email'],
                'service'    => $serviceName,
                'date_label' => $date->format('l, F j, Y'),
                'time_label' => $TIMES[$old['time']],
                'notes'      => (string)$notes,
            ]);

            $_SESSION['booking_flash'] = [
                'id'         => $appointmentId,
                'name'       => $old['fullName'],
                'email'      => $old['email'],
                'email_sent' => $emailSent,
            ];
            $_SESSION['last_booking_at'] = time();
            csrf_rotate();

            // Post/Redirect/Get: refreshing the page now only repeats a harmless GET.
            header('Location: book.php', true, 303);
            exit;
        }
    }
}

$csrf = csrf_token();
$minDate = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Book Appointment | Jun's Cut Salon and Barbershop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/form-alerts.css">
    <link rel="icon" type="image/jpg" href="assets/images/branding/favicon.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar" aria-label="Main navigation">
            <a href="index.php" class="nav-logo" aria-label="Jun's Cut Salon and Barbershop - home">
                <img src="assets/images/branding/logo-banner-light.jpg" alt="Jun's Cut Salon and Barbershop" class="logo" width="838" height="164">
            </a>
            <button class="hamburger" id="hamburger" type="button" aria-label="Open menu" aria-controls="nav-menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-menu" id="nav-menu">
               <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="services.php" class="nav-link">Services</a></li>
                <li class="nav-item"><a href="about.php" class="nav-link">About Us</a></li>
                <li class="nav-item"><a href="gallery.php" class="nav-link">Gallery</a></li>
                <li class="nav-item"><a href="features.php" class="nav-link">Features</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
                <li class="nav-item"><a href="book.php" class="nav-link nav-cta">Book Now</a></li>
            </ul>
        </nav>
        <div class="nav-overlay" id="nav-overlay"></div>
    </header>

    <main>
        <!-- Page Hero Banner -->
        <section class="page-hero booking-hero">
            <div class="page-hero-overlay"></div>
            <div class="page-hero-content">
                <h1>Book Your Appointment</h1>
                <p>Secure your slot and skip the wait</p>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> <span>/</span> <span class="current">Book Now</span>
                </div>
            </div>
        </section>

        <!-- Booking Section Enhanced -->
        <section id="book" class="booking-page-section">
            <div class="container">
                <div class="booking-page-wrapper">
                    <!-- Left Info Panel -->
                    <div class="booking-info-panel">
                        <div class="info-card">
                            <h3><i class="fas fa-clock"></i> Opening Hours</h3>
                            <ul class="info-hours">
                                <li><span>Monday - Sunday:</span> </li>
                                <li><strong>10:00 AM - 7:00 PM</strong></li>
                            </ul>
                        </div>
                        <div class="info-card">
                            <h3><i class="fas fa-phone-alt"></i> Contact Us</h3>
                            <p><strong>Phone:</strong> +63 927 558 8671</p>
                            <p><strong>Email:</strong> junluter1016@gmail.com</p>
                        </div>
                        <div class="info-card">
                            <h3><i class="fas fa-map-marker-alt"></i> Location</h3>
                            <p>Unit 110–111, Cartagena Suites<br>Poblacion, Makati City, Philippines</p>
                        </div>
                        <div class="info-card">
                            <h3><i class="fas fa-info-circle"></i> Booking Tips</h3>
                            <ul class="tips-list">
                                <li><i class="fas fa-check-circle"></i> Please arrive 5-10 minutes early</li>
                                <li><i class="fas fa-check-circle"></i> For cancellations, notify us 2 hours before</li>
                                <li><i class="fas fa-check-circle"></i> Walk-ins are welcome but priority goes to bookings</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Booking Form Panel -->
                    <div class="booking-form-panel">
                        <div class="form-header">
                            <h2>Book Your Appointment</h2>
                            <p>Fill out the form below and we'll confirm your booking shortly</p>
                        </div>

                        <?php if ($flash): ?>
                        <!-- Server-rendered result (shown once after a saved booking) -->
                        <div class="booking-success<?= empty($flash['email_sent']) ? ' is-warning' : '' ?>" id="bookingSuccess">
                            <i class="fas fa-<?= empty($flash['email_sent']) ? 'exclamation-circle' : 'check-circle' ?>"></i>
                            <h3>Booking Request Received</h3>
                            <p>Thank you, <strong><?= e($flash['name']) ?></strong>. Your request is saved as appointment. 
                                <span class="ref-id">#<?= (int)$flash['id'] ?></span>.</p>
                            <div class="pending-note">
                                <strong>Status: Pending approval.</strong> Your appointment is <strong>not confirmed yet</strong>.
                                It is only confirmed once our team approves it, and we'll contact you by SMS or email.
                            </div>
                            <?php if (!empty($flash['email_sent'])): ?>
                                <p>A summary was sent to <strong><?= e($flash['email']) ?></strong>. If you don't see it in your inbox, please check your Spam or Junk folder and mark it as 'Not Spam'.</p>
                            <?php else: ?>
                                <p>We received your request, but <strong>we couldn't send the email summary</strong> to
                                    <?= e($flash['email']) ?>. Please note your appointment ID
                                    <strong>#<?= (int)$flash['id'] ?></strong>; you don't need to submit the form again.</p>
                            <?php endif; ?>
                            <button type="button" class="btn-outline-small" onclick="window.location.href='book.php'">Book Another</button>
                        </div>

                        <?php else: ?>

                        <?php if ($errors): ?>
                        <div class="form-alert form-alert-error" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <strong>Please fix the following:</strong>
                                <ul>
                                    <?php foreach ($errors as $msg): ?>
                                        <li><?= e($msg) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <?php endif; ?>

                        <form class="booking-form-enhanced" id="bookingForm" method="post" action="book.php">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <div class="hp-field" aria-hidden="true">
                                <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                            </div>

                            <div class="form-row-2col">
                                <div class="form-group">
                                    <label for="fullName"><i class="fas fa-user"></i> Full Name *</label>
                                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" maxlength="100" value="<?= e($old['fullName']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone"></i> Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" maxlength="11" value="<?= e($old['phone']) ?>" required>
                                </div>
                            </div>

                            <div class="form-row-2col">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                                    <input type="email" id="email" name="email" placeholder="Enter your email address" maxlength="150" value="<?= e($old['email']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="service"><i class="fas fa-cut"></i> Service Type *</label>
                                    <select id="service" name="service" required>
                                        <option value="">Select a service</option>
                                        <?php foreach ($SERVICE_GROUPS as $groupName => $ids): ?>
                                        <optgroup label="<?= e($groupName) ?>">
                                            <?php foreach ($ids as $value): ?>
                                            <option value="<?= e($value) ?>"<?= $old['service'] === $value ? ' selected' : '' ?>><?= e($SERVICES[$value][1]) ?></option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                        <?php endforeach; ?>
                                        <option value="other"<?= $old['service'] === 'other' ? ' selected' : '' ?>>Other Service</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-2col">
                                <div class="form-group">
                                    <label for="date"><i class="fas fa-calendar"></i> Preferred Date *</label>
                                    <input type="date" id="date" name="date" min="<?= e($minDate) ?>" value="<?= e($old['date']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="time"><i class="fas fa-clock"></i> Preferred Time *</label>
                                    <select id="time" name="time" required>
                                        <option value="">Select a time</option>
                                        <?php foreach ($TIMES as $value => $label): ?>
                                        <option value="<?= e($value) ?>"<?= $old['time'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message"><i class="fas fa-comment"></i> Special Requests or Notes</label>
                                <textarea id="message" name="message" rows="4" maxlength="1000"
                                    placeholder="Any special requests, allergies, or additional information..."><?= e($old['message']) ?></textarea>
                            </div>

                            <button type="submit" class="submit-btn-enhanced">
                                <i class="fas fa-calendar-check"></i> Submit Booking Request
                            </button>

                            <p class="form-disclaimer">
                                <i class="fas fa-shield-alt"></i> We respect your privacy. Your information is secure with us.
                            </p>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Services Section -->
        <section class="popular-services">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Our Most Requested</span>
                    <h2>Popular Services</h2>
                    <p>Pick one to add it to your booking form above</p>
                </div>
                <div class="svc-grid" id="featuredServices"></div>
            </div>
        </section>
    </main>

    <!-- Enhanced Footer -->
<footer>
    <div class="footer-content">
        <div class="footer-col">
            <div class="footer-logo">
                <img src="assets/images/branding/logo-banner-light.jpg" alt="Jun's Cut Salon and Barbershop logo">
            </div>
            <p>Premium haircuts and grooming services in the heart of Makati. Your style, our passion.</p>
            <div class="social-links">
                <a href="https://www.facebook.com/profile.php?id=61584180612265" target="_blank" rel="noopener" aria-label="Jun's Cut on Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="features.php">Features</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="book.php">Book Now</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Visit Us</h4>
            <p><i class="fas fa-location-dot"></i> Unit 110&ndash;111, Cartagena Suites,<br> Poblacion, Makati City, Philippines</p>
            <p><i class="fas fa-phone"></i> <a href="tel:+639275588671" style="text-decoration:none">+63 927 558 8671</a></p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:junluter1016@gmail.com" style="text-decoration:none">junluter1016@gmail.com</a></p>
        </div>
        <div class="footer-col">
            <h4>Opening Hours</h4>
            <ul class="hours">
                <li>Mon - Sun: <span>10:00 AM - 7:00 PM</span></li>
                <li class="holiday">Closed: Public Holidays</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Jun's Cut Salon and Barbershop. All rights reserved. | Crafted with <i class="fas fa-scissors"></i> in Makati</p>
    </div>
</footer>

<script src="assets/js/services-data.js"></script>
<script src="assets/js/services.js"></script>
<script src="assets/js/booking-prefill.js"></script>
<script src="assets/js/script.js"></script>
</body>

</html>
