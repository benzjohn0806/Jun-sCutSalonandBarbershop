<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Jun's Cut Salon and Barbershop | Hair, Nails &amp; Grooming in Makati</title>
    <meta name="description" content="Jun's Cut Salon and Barbershop in Poblacion, Makati. Haircuts, color, rebonding, nails, lashes, waxing and more. Book your appointment online.">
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
        <!-- Hero -->
        <section id="home" class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="hero-badge">Est. 2025 &bull; Poblacion, Makati</span>
                    <h1>Where barbershop craft meets <span class="gold-text">salon glam.</span></h1>
                    <p>From classic cuts to color, rebonding, nails and lashes, we make sure you leave the chair looking and feeling your absolute best.</p>
                    <div class="hero-buttons">
                        <a href="book.php" class="btn-primary">Book an Appointment <i class="fas fa-arrow-right"></i></a>
                        <a href="services.php" class="btn-outline">Explore Services</a>
                    </div>
                    <div class="hero-facts">
                        <div><strong>10&ndash;7</strong>Open every day</div>
                        <div><strong data-service-count>69</strong>Services on the menu</div>
                        <div><strong>Walk-ins</strong>Welcome</div>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="false">
                    <div class="hero-arch"><img src="assets/images/shop/salon.jpg" alt="The pink salon lounge at Jun's Cut"></div>
                    <div class="hero-square"><img src="assets/images/shop/barbershop-floor.jpg" alt="Barber stations at Jun's Cut"></div>
                    <div class="hero-seal"><span>Est.<br>2025</span></div>
                    <div class="hero-chip"><b>Two chairs, one house</b>Barbershop precision. Salon softness.</div>
                </div>
            </div>
        </section>

        <div class="marquee" aria-hidden="true"><div class="marquee-track"><span>Hair</span><span>Nails</span><span>Eyelash</span><span>Waxing</span><span>Facial</span><span>Gluta</span><span>Barbershop</span><span>Salon</span><span>Poblacion, Makati</span><span>Hair</span><span>Nails</span><span>Eyelash</span><span>Waxing</span><span>Facial</span><span>Gluta</span><span>Barbershop</span><span>Salon</span><span>Poblacion, Makati</span></div></div>

        <!-- Introduction -->
        <section class="intro">
            <div class="container intro-grid">
                <div class="intro-photo reveal"><img src="assets/images/shop/entrance.png" alt="Jun's Cut Salon and Barbershop storefront"></div>
                <div class="intro-text reveal">
                    <span class="section-tag">Welcome to Jun's Cut</span>
                    <h2>Self-care is more than a luxury. It's a <span class="gold-text">lifestyle.</span></h2>
                    <p>Jun's Cut Salon &amp; Barbershop was established in 2025. Our studio offers professional hair, nails, eyelash, waxing, facial and gluta services, delivered in a clean, relaxing and welcoming space.</p>
                    <div class="intro-two">
                        <div><h3>The Barbershop</h3><p>Precision scissor cuts, modern fades &amp; tapers and hot towel treatments.</p></div>
                        <div><h3>The Salon</h3><p>Color, rebonding, treatments, nails, lashes and waxing, from everyday care to special-occasion glam.</p></div>
                    </div>
                    <a href="about.php" class="btn-outline">More About Us</a>
                </div>
            </div>
        </section>

        <!-- Featured services -->
        <section id="services" class="featured">
            <div class="container">
                <div class="featured-head reveal">
                    <div class="section-header">
                        <span class="section-tag">Popular Services</span>
                        <h2>Our most-booked <span class="gold-text">favorites</span></h2>
                        <p>Choose a service and we'll take you straight to the booking form with it already selected.</p>
                    </div>
                    <a href="services.php" class="btn-outline">View All <span data-service-count>69</span> Services</a>
                </div>
                <div class="svc-grid" id="featuredServices"></div>
            </div>
        </section>

        <!-- Gallery teaser -->
        <section id="gallery" class="gallery-section">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-tag">Our Work &amp; Space</span>
                    <h2>A look inside the <span class="gold-text">house</span></h2>
                    <p>Our studio and a few of the results our clients walk out with.</p>
                </div>
                <div class="mosaic reveal">
                    <div class="gallery-item"><img src="assets/images/shop/salon.jpg" alt="Salon lounge"><div class="gallery-overlay"><span>The salon lounge</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/hair.jpg" alt="Protein straightening bond treatment with hair color"><div class="gallery-overlay"><span>Protein Straightening Bond Treatment with Hair Color</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/manicure.jpg" alt="Manicure"><div class="gallery-overlay"><span>Manicure</span></div></div>
                    <div class="gallery-item"><img src="assets/images/shop/barbershop-floor.jpg" alt="Barber stations"><div class="gallery-overlay"><span>Barber stations</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/pedicure.jpg" alt="Pedicure"><div class="gallery-overlay"><span>Pedicure</span></div></div>
                </div>
                <div class="gallery-more"><a href="gallery.php" class="btn-outline">See the Full Gallery</a></div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="testimonials-section">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-tag">Client Love</span>
                    <h2>What our clients say</h2>
                    <p>Real experiences from happy customers.</p>
                </div>
                <div class="testimonials-grid reveal">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"Best barber in Makati! Jun gave me the perfect fade and the hot towel shave was incredibly relaxing. Will definitely come back."</p>
                        <div class="client-info"><strong>Mark Dela Cruz</strong><div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div></div>
                    </div>
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"I had my hair colored and rebonded here &mdash; amazing results! The staff is super friendly and the salon is very clean. 10/10."</p>
                        <div class="client-info"><strong>Isabella Reyes</strong><div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div></div>
                    </div>
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"The ambiance is so relaxing, and they really listen to what you want. My go-to salon in Poblacion!"</p>
                        <div class="client-info"><strong>James Lim</strong><div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Hours, location, contact -->
        <section class="visit" id="visit">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-tag">Visit Us</span>
                    <h2>Find your chair in <span class="gold-text">Poblacion</span></h2>
                    <p>Walk-ins are welcome, but priority goes to bookings.</p>
                </div>
                <div class="visit-grid reveal">
                    <div class="visit-cards">
                        <div class="visit-card">
                            <h3><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Opening Hours</h3>
                            <ul class="hours-list">
                                <li><span>Monday &ndash; Sunday</span><strong>10:00 AM &ndash; 7:00 PM</strong></li>
                                <li class="holiday"><span>Public holidays</span><strong>Closed</strong></li>
                            </ul>
                        </div>
                        <div class="visit-card">
                            <h3><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg> Location</h3>
                            <p>Unit 110&ndash;111, Cartagena Suites Condominium<br>Bagong Diwa St., Poblacion, Makati City 1210</p>
                            <p style="margin-top:.6rem"><a href="https://www.google.com/maps/search/?api=1&amp;query=Cartagena+Suites+Condominium+Poblacion+Makati" target="_blank" rel="noopener">Get directions</a></p>
                        </div>
                        <div class="visit-card">
                            <h3><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg> Contact</h3>
                            <p><a href="tel:+639275588671">+63 927 558 8671</a></p>
                            <p><a href="mailto:junluter1016@gmail.com">junluter1016@gmail.com</a></p>
                            <p><a href="https://www.facebook.com/profile.php?id=61584180612265" target="_blank" rel="noopener">Message us on Facebook</a></p>
                        </div>
                    </div>
                    <div class="visit-map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4650.929215492272!2d121.02732527510557!3d14.568941985913666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c9ac5dfa2f07%3A0x99070c3e5da2a9f0!2sCartagena%20Suites%20Condominium!5e1!3m2!1sen!2sph!4v1786862918921!5m2!1sen!2sph" title="Map to Jun's Cut Salon and Barbershop at Cartagena Suites, Poblacion, Makati" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to action -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content reveal">
                    <h2>Ready for a <em>fresh new look?</em></h2>
                    <p>Pick your service, choose a time, and we'll take care of the rest.</p>
                    <div class="cta-buttons">
                        <a href="book.php" class="btn-primary btn-large">Book an Appointment <i class="fas fa-calendar-check"></i></a>
                        <a href="services.php" class="btn-outline btn-large">Browse Services</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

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
<script src="assets/js/script.js"></script>
</body>

</html>
