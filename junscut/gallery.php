<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Gallery | Jun's Cut Salon and Barbershop</title>
    <meta name="description" content="See our salon, barber stations and the work we do at Jun's Cut in Poblacion, Makati.">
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
        <section class="page-hero gallery-hero">
            <div class="page-hero-content">
                <h1>Gallery</h1>
                <p>A look at our space and the work that leaves our chairs.</p>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> <span>/</span> <span class="current">Gallery</span>
                </div>
            </div>
        </section>

        <section class="gallery-section">
            <div class="container">
                <div class="gallery-page-grid">
                    <div class="gallery-item"><img src="assets/images/shop/salon.jpg" alt="The salon lounge at Jun's Cut"><div class="gallery-overlay"><span>The salon lounge at Jun's Cut</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/hair.jpg" alt="Protein Straightening Bond Treatment with Hair Color"><div class="gallery-overlay"><span>Protein Straightening Bond Treatment with Hair Color</span></div></div>
                    <div class="gallery-item"><img src="assets/images/shop/barbershop-floor.jpg" alt="Barber stations"><div class="gallery-overlay"><span>Barber stations</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/manicure.jpg" alt="Manicure"><div class="gallery-overlay"><span>Manicure</span></div></div>
                    <div class="gallery-item"><img src="assets/images/shop/entrance.png" alt="Our storefront at Cartagena Suites, Poblacion"><div class="gallery-overlay"><span>Our storefront at Cartagena Suites, Poblacion</span></div></div>
                    <div class="gallery-item"><img src="assets/images/services/pedicure.jpg" alt="Pedicure"><div class="gallery-overlay"><span>Pedicure</span></div></div>
                    <div class="gallery-item"><img src="assets/images/shop/reception.jpg" alt="Reception and nail station"><div class="gallery-overlay"><span>Reception and nail station</span></div></div>
                    <div class="gallery-item"><img src="assets/images/shop/stockroom.jpg" alt="Our organized stockroom"><div class="gallery-overlay"><span>Our organized stockroom</span></div></div>
                </div>
                <p class="gallery-more" style="color:var(--muted)">Click any photo to enlarge it.</p>
            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Love what you see? <em>Book your chair.</em></h2>
                    <p>Your next transformation is one appointment away.</p>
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

<script src="assets/js/script.js"></script>
</body>

</html>
