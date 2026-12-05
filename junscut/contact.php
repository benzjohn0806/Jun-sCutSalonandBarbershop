<?php
declare(strict_types=1);

/**
 * contact.php — replaces contact.php.
 * Same page, same design. Adds: server-side validation, MySQLi prepared INSERT,
 * CSRF protection, Post/Redirect/Get (refresh-safe), a notification email to the
 * barbershop and a separate acknowledgement email to the customer.
 */

require_once 'C:/xampp/junscut-private/src/bootstrap.php';

// Option value => text saved in the database and shown in emails
$SUBJECTS = [
    'inquiry'   => 'General Inquiry',
    'booking'   => 'Booking Question',
    'feedback'  => 'Feedback',
    'complaint' => 'Report an Issue',
];

$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

$errors = [];
$old = ['fullName' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = post_str($field, $field === 'message');
    }
    $old['phone'] = preg_replace('/[\s\-().]/', '', $old['phone']) ?? '';

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form expired or was already submitted. Please check the details and try again.';
    } elseif (post_str('website') !== '') {
        $errors[] = 'We could not process this request. Please try again.';          // honeypot filled in
    } elseif (time() - (int)($_SESSION['last_contact_at'] ?? 0) < 20) {
        $errors[] = 'Please wait a few seconds before sending another message.';
    } else {
        if ($old['fullName'] === '') {
            $errors[] = 'Full Name is required.';
        } elseif (str_len($old['fullName']) < 2 || str_len($old['fullName']) > 100) {
            $errors[] = 'Full Name must be between 2 and 100 characters.';
        } elseif (!preg_match("/^\p{L}[\p{L}\s.'\-]*$/u", $old['fullName'])) {
            $errors[] = 'Full Name can only contain letters, spaces, apostrophes, periods and hyphens.';
        }

        if ($old['email'] === '') {
            $errors[] = 'Email Address is required.';
        } elseif (str_len($old['email']) > 150 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address (maximum 150 characters).';
        }

        // Phone is optional; if given it must be 11 digits (same rule as the page script)
        if ($old['phone'] !== '' && !preg_match('/^\d{11}$/', $old['phone'])) {
            $errors[] = 'Phone Number must be exactly 11 digits (or leave it blank).';
        }

        if ($old['subject'] === '' || !isset($SUBJECTS[$old['subject']])) {
            $errors[] = 'Please select a subject from the list.';
        }

        if ($old['message'] === '') {
            $errors[] = 'Message is required.';
        } elseif (str_len($old['message']) < 10) {
            $errors[] = 'Message must be at least 10 characters.';
        } elseif (str_len($old['message']) > 2000) {
            $errors[] = 'Message must be 2000 characters or fewer.';
        }
    }

    if (!$errors) {
        $subjectName = $SUBJECTS[$old['subject']];
        $phoneValue  = $old['phone'] !== '' ? $old['phone'] : null;
        $saved = false;

        try {
            $stmt = db()->prepare(
                'INSERT INTO contact_messages (full_name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssss', $old['fullName'], $old['email'], $phoneValue, $subjectName, $old['message']);
            $stmt->execute();
            $stmt->close();
            $saved = true;
        } catch (Throwable $ex) {
            app_log('Contact INSERT failed: ' . $ex->getMessage());
            $errors[] = 'Sorry, we could not send your message right now. Please try again in a few minutes or call ' . SHOP_PHONE . '.';
        }

        if ($saved) {
            // Saved. Never insert again, whatever happens with the emails.
            $result = send_contact_emails([
                'name'    => $old['fullName'],
                'email'   => $old['email'],
                'phone'   => $old['phone'],
                'subject' => $subjectName,
                'message' => $old['message'],
            ]);
            if (!$result['notify']) {
                app_log('Contact message saved but the notification email to the shop FAILED (customer: ' . $old['email'] . ')');
            }

            $_SESSION['contact_flash'] = [
                'name'     => $old['fullName'],
                'email'    => $old['email'],
                'ack_sent' => $result['ack'],
            ];
            $_SESSION['last_contact_at'] = time();
            csrf_rotate();

            header('Location: contact.php', true, 303);   // refresh-safe
            exit;
        }
    }
}

$csrf = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Contact Us | Jun's Cut Salon and Barbershop</title>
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
        <!-- Contact Section -->
        <section class="contact-section">
            <div class="contact-container">
                <!-- Left Panel - Contact Info -->
                <div class="contact-info-panel">
                    <h2>Contact Us</h2>
                    <p>We'd love to hear from you</p>

                    <div class="contact-details">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Phone Number</h4>
                                <p>+63 927 558 8671</p>
                                <p class="small-note">Call us for quick inquiries</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Email Address</h4>
                                <p>junluter1016@gmail.com</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Our Location</h4>
                                <p>Unit 110-111, Cartagena Suites Condominium</p>
                                <p>Bagong Diwa St., Poblacion Makati City, 1210</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Opening Hours</h4>
                                <p>Monday - Sunday: 10:00 AM - 7:00 PM</p>
                                <p class="small-note">Walk-ins welcome, bookings preferred</p>
                            </div>
                        </div>

                    </div>

                </div>
<!-- Right Panel - Contact Form -->
<div class="contact-form-panel">
<?php if ($flash): ?>
    <!-- Server-rendered result (shown once after a saved message) -->
    <div id="contactSuccess">
        <div class="success-message-centered<?= empty($flash['ack_sent']) ? ' is-warning' : '' ?>">
            <i class="fas fa-<?= empty($flash['ack_sent']) ? 'exclamation-circle' : 'check-circle' ?>"></i>
            <h3>Message Received!</h3>
            <p>Thank you for reaching out, <strong><?= e($flash['name']) ?></strong>!</p>
            <?php if (!empty($flash['ack_sent'])): ?>
                <p>We'll get back to you within 24 hours. A confirmation was sent to <strong><?= e($flash['email']) ?></strong>.</p>
            <?php else: ?>
                <p>We'll get back to you within 24 hours. However, <strong>we couldn't send the confirmation email</strong>
                    to <?= e($flash['email']) ?>. Your message was saved, so you don't need to send it again.</p>
            <?php endif; ?>
            <button type="button" class="btn-new-message" onclick="window.location.href='contact.php'">Send Another Message</button>
        </div>
    </div>
<?php else: ?>
    <div class="form-header" id="formHeader">
        <h3>Send Us a Message</h3>
        <p>Fill out the form below and we'll get back to you as soon as possible</p>
    </div>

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

    <form class="contact-form-enhanced" id="contactForm" method="post" action="contact.php">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div class="hp-field" aria-hidden="true">
            <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" maxlength="100" value="<?= e($old['fullName']) ?>">
            </div>
            <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" maxlength="150" value="<?= e($old['email']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number (11 digits)" maxlength="11" value="<?= e($old['phone']) ?>">
            </div>
            <div class="form-group">
                <label>Subject <span class="required">*</span></label>
                <select id="subject" name="subject">
                    <option value="">Select a subject</option>
                    <?php foreach ($SUBJECTS as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $old['subject'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Message <span class="required">*</span></label>
            <textarea id="message" name="message" rows="5" maxlength="2000" placeholder="Please provide details about your inquiry..."><?= e($old['message']) ?></textarea>
        </div>

        <button type="submit" class="submit-btn">
            <i class="fas fa-paper-plane"></i> Send Message
        </button>
    </form>
<?php endif; ?>
</div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Find Us</span>
                    <h2>Our Location</h2>
                    <p>Visit us at our salon in the heart of Poblacion, Makati</p>
                </div>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4650.929215492272!2d121.02732527510557!3d14.568941985913666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c9ac5dfa2f07%3A0x99070c3e5da2a9f0!2sCartagena%20Suites%20Condominium!5e1!3m2!1sen!2sph!4v1786862918921!5m2!1sen!2sph"
                        width="100%"
                        height="600"
                        style="border:0; border-radius: 24px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="map-note">
                    <p><i class="fas fa-parking"></i> Parking available nearby | <i class="fas fa-train"></i> Accessible via Jeepney/Trike from Ayala MRT</p>
                </div>
            </div>
        </section>

        <!-- FAQ Section - FIXED -->
        <section class="faq-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Help Center</span>
                    <h2>Frequently Asked Questions</h2>
                    <p>Quick answers to common questions</p>
                </div>
                <div class="faq-grid">
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <i class="fas fa-question-circle"></i>
                            <span>Do I need to book an appointment?</span>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Walk-ins are welcome, but we highly recommend booking an appointment to avoid long wait times and guarantee your preferred time slot.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <i class="fas fa-question-circle"></i>
                            <span>What payment methods do you accept?</span>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>We accept cash, GCash, Maya, and credit/debit cards (Visa, Mastercard).</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <i class="fas fa-question-circle"></i>
                            <span>Do you offer services for kids?</span>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! We offer kids haircuts for children 12 years and under for only ₱250.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <i class="fas fa-question-circle"></i>
                            <span>What is your cancellation policy?</span>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Please notify us at least 2 hours before your appointment for cancellations or rescheduling.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <i class="fas fa-question-circle"></i>
                            <span>Do you offer bridal packages?</span>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! We offer special bridal packages including hair, makeup, and nail services. Please contact us for more details.</p>
                        </div>
                    </div>
                </div>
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

    <script src="assets/js/script.js"></script>

</body>

</html>
