# Salone Mobility Authority Portal

An academic PHP and MySQL web programming project for a fictional Sierra Leonean public service organization. The portal provides registration, secure sign in, member profiles, a personalized dashboard, events and workshops, learning resources, community conversations, administration, and safe sign out.

## Organization concept

**Salone Mobility Authority (SMA)** is an invented identity for this assignment. Its goal is to make public transport services easier to access and understand across Sierra Leone. The green and gold identity takes inspiration from the national colours, and the custom SMA mark is stored locally in `assets/img/sma-mark.svg`.

## Features

- Responsive homepage with service overview and clear account actions
- Registration with validation for name, username, email, district, and password
- Password hashing and password confirmation
- Secure login by username or email, with session renewal and failed attempt throttling
- CSRF tokens for account forms and sign out
- Personalized dashboard with account details, membership date, and previous sign in
- Upcoming events and workshops with member RSVPs
- Curated learning-resource library with categorized links
- Member community board with posts and threaded replies
- Administrator dashboard for publishing events and resources, changing member roles, and moderating community posts
- Flash messages, output escaping, and adaptive mobile layout
- MySQL schema created automatically on first request (or imported from `setup.sql`)

## Run locally with XAMPP

1. Copy the project folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open `http://localhost/sl-portal/` in a browser.
4. Create an account, sign in, and open the dashboard.

The default database settings are in `config.php` (`localhost`, database `sl_portal_recovered`, user `root`, blank password). Update those constants if your local MySQL setup differs. The MySQL user needs permission to create the database when using automatic setup; alternatively, import `setup.sql` through phpMyAdmin. The original `sl_portal` database is left in place as a backup of the earlier setup.

## Put the portal online

Use a web host that supports PHP 8+, PDO MySQL, and MySQL or MariaDB. GitHub Pages cannot run this PHP application. Shared hosting is usually easier than exposing your laptop because the live site remains available while your computer is off.

1. Create a hosting account and a free subdomain or connect a domain.
2. In the host control panel, create a MySQL database and database user, and grant that user access to the database.
3. Import `setup.sql` into that selected database with the host's phpMyAdmin. The SQL file intentionally does not try to create or select a database because shared hosts assign their own database names.
4. In `config.php`, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` to the values from the host. Set `DB_AUTO_CREATE` to `false`.
5. Upload the project files to the host's web root. Keep `config.php` private and do not commit it with hosting credentials to a public repository.
6. Open the HTTPS site on a phone using mobile data to confirm that it is public. Create the QR code from that final HTTPS address.

For a public repository, copy `config.example.php` to `config.php` and fill in your local values. The footer omits the student ID by default to avoid publishing it; set `SMA_STUDENT_ID` only in a private environment if the assignment specifically requires it to appear.

## Set up an administrator

1. Register a normal account in the portal.
2. In phpMyAdmin, select `sl_portal_recovered` and open the SQL tab.
3. Run `UPDATE users SET role = 'admin' WHERE email = 'your-registered-email@example.com';` with the email you registered.
4. Sign out and sign back in so the administrator role is loaded into your session. The **Admin** link will appear in the navigation.

Administrators can create upcoming events, add resource links, remove outdated content, moderate community posts, and grant or remove administrator access for other members. The active administrator cannot remove their own access from the admin page.

## Project structure

```text
assets/
  css/style.css       Responsive visual design
  img/sma-mark.svg    Original organization mark
includes/
  functions.php       Sessions, CSRF, escaping, flash messages
  header.php          Shared navigation and page shell
  footer.php          Shared footer
config.php            Organization and database settings
db.php                 PDO connection and first-run schema setup
index.php              Public landing page
signup.php              Account registration
login.php               Account sign in
dashboard.php           Authenticated member dashboard
logout.php              CSRF-protected sign out
events.php               Events, workshops, and RSVPs
resources.php            Categorized learning library
community.php            Member posts and replies
admin.php                Role-protected content and member management
setup.sql               Optional database schema
```

## Assignment author

The footer retains the student details supplied in the original assignment files. Update `STUDENT_*` constants in `config.php` if any of those details need correction.
