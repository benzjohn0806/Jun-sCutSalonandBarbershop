# Admin panel setup (XAMPP)

The public website does not have a customer login. The admin area is separate at:

`http://localhost/junscut/admin-portal-7k2/login.php`

You can rename `admin-portal-7k2` to another private-looking folder name, but the folder name is not a security measure by itself. Keep username/password authentication enabled.

## 1. Keep the private app folder outside `htdocs`

Copy `junscut-private` to `C:\xampp\junscut-private`. The public folder is `junscut-main\junscut` and should be placed at `C:\xampp\htdocs\junscut`.

`book.php` and `contact.php` already use `C:/xampp/junscut-private/src/bootstrap.php`.

## 2. Configure the private `.env`

Create `C:\xampp\junscut-private\.env` using `.env.example` as a guide. Keep your existing database credentials and database name from your current setup. Do not put `.env` in `htdocs` or share it publicly.

Add:
- `ADMIN_USERNAME=choose-a-username`
- `ADMIN_PASSWORD_HASH=the-output-from-step-3`

## 3. Generate a password hash

Open Command Prompt and run:

```bat
C:\xampp\php\php.exe -r "echo password_hash('PUT_A_LONG_UNIQUE_PASSWORD_HERE', PASSWORD_DEFAULT), PHP_EOL;"
```

Replace the example password with a long unique password, run the command, and copy the hash output into `ADMIN_PASSWORD_HASH`. Do not put the plain-text password in `.env`.

## 4. Database requirements

The admin panel reads these existing tables:
- `booking_appointments` (including a primary key and `status`)
- `contact_messages` (including a primary key)

It does not create fake records. Dashboard counts and lists are queried from MySQL each time the panel loads. Booking status changes use the existing `status` column. If your column is an ENUM that does not include `Pre-Approved`, `Approved`, `Rejected`, `Cancelled`, or `Completed`, adjust the ENUM to the exact workflow your project needs before using those options.

The contact inbox displays all messages. A “Mark read” action appears only if the table has `is_read`, `read_status`, or `status`.

## 5. First test

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/junscut/admin-portal-7k2/login.php`.
3. Sign in with the username and password matching your `.env`.
4. Submit a test booking and a test contact message on the public website.
5. Refresh the admin panel and verify those exact records appear.
6. Test a status update and confirm it changes in phpMyAdmin.

If your local project path differs from `C:\xampp\htdocs\junscut`, update the private bootstrap `require_once` path in `admin-portal-7k2/_admin.php`, `book.php`, and `contact.php` to the actual private bootstrap location.
