<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Our Features | Jun's Cut Salon and Barbershop</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
        <section class="page-hero features-hero">
            <div class="page-hero-overlay"></div>
            <div class="page-hero-content">
                <h1>Our Features</h1>
                <p>Discover what makes Jun's Cut the premier choice for grooming</p>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> <span>/</span> <span class="current">Features</span>
                </div>
            </div>
        </section>

        <!-- Features Section Enhanced -->
        <section id="features" class="features-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Why Choose Us</span>
                    <h2>Excellence in Every <span class="gold-text">Detail</span></h2>
                    <p>We take pride in providing a clean, relaxing, and professional environment</p>
                </div>

                <div class="features-grid">
                    <!-- Feature 1 - Business Permit -->
                    <div class="feature-card">
                        <div class="feature-image">
                            <img src="assets/images/documents/business-permit.jpg" alt="Business Permit">
                            <div class="feature-badge"><i class="fas fa-certificate"></i> Licensed</div>
                        </div>
                        <div class="feature-content">
                            <div class="feature-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                            <h3>Business Permit</h3>
                            <p>Our Salon and Barbershop is fully registered under DTI, ensuring legitimacy and trustworthiness for all our valued customers.</p>
                        </div>
                    </div>

                    <!-- Feature 2 - Barbershop -->
                    <div class="feature-card reverse">
                        <div class="feature-content">
                            <div class="feature-icon"><i class="fas fa-cut"></i></div>
                            <h3>Professional Barbershop</h3>
                            <p>We offer excellent haircut and other barber services. Our skilled barbers specialize in modern fades, classic cuts, and precision grooming.</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Precision Scissor Cuts</li>
                                <li><i class="fas fa-check-circle"></i> Modern Fades & Tapers</li>
                                <li><i class="fas fa-check-circle"></i> Hot Towel Treatments</li>
                                <li><i class="fas fa-check-circle"></i> Beard Sculpting</li>
                            </ul>
                        </div>
                        <div class="feature-image">
                            <img src="assets/images/shop/barbershop-floor.jpg" alt="Barbershop Interior">
                            <div class="feature-badge"><i class="fas fa-scissors"></i> Barbershop</div>
                        </div>
                    </div>

                    <!-- Feature 3 - Reception -->
                    <div class="feature-card">
                        <div class="feature-image">
                            <img src="assets/images/shop/reception.jpg" alt="Reception Area">
                            <div class="feature-badge"><i class="fas fa-credit-card"></i> Cash/Cashless</div>
                        </div>
                        <div class="feature-content">
                            <div class="feature-icon"><i class="fas fa-laptop"></i></div>
                            <h3>Modern Reception</h3>
                            <p>You can pay your cash through the reception — Cash or Cashless (Online). We accept GCash, Maya, Credit/Debit Cards, and traditional cash payments.</p>
                        </div>
                    </div>

                    <!-- Feature 4 - Salon Room -->
                    <div class="feature-card reverse">
                        <div class="feature-content">
                            <div class="feature-icon"><i class="fas fa-spa"></i></div>
                            <h3>Luxurious Salon Room</h3>
                            <p>We offer a lot of Salon Services and giving you the best experience. From hair coloring to rebonding and specialized treatments.</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Hair Coloring & Highlights</li>
                                <li><i class="fas fa-check-circle"></i> Rebonding & Relaxing</li>
                                <li><i class="fas fa-check-circle"></i> Keratin Treatments</li>
                                <li><i class="fas fa-check-circle"></i> Manicure & Pedicure</li>
                            </ul>
                        </div>
                        <div class="feature-image">
                            <img src="assets/images/shop/salon.jpg" alt="Salon Interior">
                            <div class="feature-badge"><i class="fas fa-magic"></i> Salon Services</div>
                        </div>
                    </div>

                    <!-- Feature 5 - Stockroom -->
                    <div class="feature-card">
                        <div class="feature-image">
                            <img src="assets/images/shop/stockroom.jpg" alt="Stockroom">
                            <div class="feature-badge"><i class="fas fa-boxes"></i> Fully Stocked</div>
                        </div>
                        <div class="feature-content">
                            <div class="feature-icon"><i class="fas fa-warehouse"></i></div>
                            <h3>Organized Stockroom</h3>
                            <p>We got dozens of stock for your needs! All sorted and organized. Premium products from trusted brands are always available for your service.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Additional Highlights Section -->
        <section class="highlights-section">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">What Sets Us Apart</span>
                    <h2>Our Premium Advantages</h2>
                    <p>Experience the Jun's Cut difference</p>
                </div>
                <div class="highlights-grid">
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-hand-sparkles"></i></div>
                        <h3>Premium Products</h3>
                        <p>We use only salon-grade, professional products that protect and nourish your hair.</p>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-broom"></i></div>
                        <h3>Spotless Cleanliness</h3>
                        <p>All tools are sterilized after each use. Our salon follows strict sanitation protocols.</p>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-clock"></i></div>
                        <h3>Timely Service</h3>
                        <p>We value your time. Efficient service without compromising quality.</p>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-smile"></i></div>
                        <h3>Friendly Staff</h3>
                        <p>Our team is trained to provide warm, professional, and personalized service.</p>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-wifi"></i></div>
                        <h3>Free WiFi</h3>
                        <p>Stay connected while you wait. Complimentary high-speed internet.</p>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="fas fa-music"></i></div>
                        <h3>Relaxing Ambiance</h3>
                        <p>Enjoy soothing music and a calm atmosphere during your service.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Experience Our Features Firsthand</h2>
                    <p>Visit Jun's Cut Salon and Barbershop today and discover why we're Makati's trusted grooming destination.</p>
                    <div class="cta-buttons">
                        <a href="book.php" class="btn-primary btn-large">Book an Appointment <i class="fas fa-calendar-check"></i></a>
                        <a href="contact.php" class="btn-primary btn-large">Visit Our Location <i class="fas fa-map-marker-alt"></i></a>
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