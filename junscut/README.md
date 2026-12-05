Jun-sCutSalonandBarbershop

- Bonotan, Benzjohn T.
- Bamuya, Kim Jason
- Olivar, Kent
- Caban, Paul Andrew

  Section: BSIT 2-Y1-2

## Folder layout

    junscut/                      (C:\xampp\htdocs\junscut)
      index.php, about.php, services.php, gallery.php, features.php
      book.php, contact.php       booking + contact forms (save to MySQL, send email)
      jc-9aeba1abc68c3462a446da97/   SECRET admin panel (see below)
      assets/
        css/      style.css, form-alerts.css
        js/       script.js, services.js, booking-prefill.js, services-data.js
        images/
          branding/   logos + favicon
          shop/       salon, reception, entrance, stockroom, barbershop floor
          services/   hair, manicure, pedicure
          team/       staff photos
          documents/  business permit

    junscut-private/              (C:\xampp\junscut-private, NOT public)
      .env, src/ (bootstrap, db, mailer, catalog, admin/), sql/schema.sql, tools/, logs/

Services and prices are edited in ONE place: assets/js/services-data.js.
Images in that file are paths inside assets/images/ (e.g. "services/hair.jpg").

## Admin panel

Address: http://localhost/junscut/jc-9aeba1abc68c3462a446da97/
Settings (ADMIN_SLUG, ADMIN_USERNAME, ADMIN_PASSWORD_HASH) are in junscut-private/.env.
Change the password: php junscut-private/tools/make-admin-password.php
