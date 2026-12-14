EVENTHUB — SCHOOL EVENT REGISTRATION SYSTEM
============================================

REQUIREMENTS
- XAMPP with Apache, MySQL, and PHP 8.0 or newer
- A web browser
- Visual Studio Code (optional, for editing)
- Internet access for the Bootstrap stylesheet and JavaScript bundle loaded from jsDelivr. The application itself has no API or hosted backend.

INSTALL ON WINDOWS WITH XAMPP
1. Extract the event_registration folder into C:\xampp\htdocs\event_registration.
2. Open the XAMPP Control Panel and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin/.
4. Select Import, choose event_registration/database.sql, and run the import. The SQL file creates the database and sample data.
5. If MySQL requires a password on your computer, edit config/database.php and set the correct $user and $pass values. The default XAMPP settings in this project are user root with a blank password.
6. Open http://localhost/event_registration/ in your browser.

DEFAULT ADMIN ACCOUNT
Email: admin@school.local
Password: Admin123!

Change the administrator password promptly. The admin account is inserted using a PHP-compatible password hash. To set a different password, create a temporary PHP file in the project with this line: <?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT); ?>. Run it through Apache, copy the output hash, then update the admin row's password value in phpMyAdmin. Delete the temporary file immediately.

CREATE A USER ACCOUNT
Choose Create account on the home page. Enter a full name, valid email, and password of at least 8 characters. Public sign-up always creates a USER account. Then log in with the new credentials.

USE THE SYSTEM
Admins can add or edit events, close registration, review registrations, approve or reject pending requests, and search registered users. Users can browse upcoming events, submit registrations, check their status, cancel pending requests, and view their profile. Event capacity counts approved registrations. The system blocks duplicate active registrations, closed events, passed events, expired deadlines, and events that have reached capacity.

PROJECT NOTES
- Both account roles are stored in the users table: admin and user.
- Forms use CSRF tokens. Database operations use PDO prepared statements. Output is escaped before display.
- Deleting an event also deletes its registrations. Deleting users cascades to their registrations.
- The project uses the /event_registration URL base. If you rename the folder, update the /event_registration paths in the PHP files and CSS links.
- Bootstrap 5 files load from jsDelivr CDN. For a fully offline visual interface, download Bootstrap 5 and point the stylesheet and script tags in includes/header.php and includes/footer.php to local files.
- For a school deployment, use individual admin accounts, a strong unique password, HTTPS, and backups. This starter application is intended for local XAMPP use.

COMMON TROUBLESHOOTING
- Database connection failed: confirm MySQL is running, database.sql was imported, and config/database.php has the correct credentials.
- Page not found: confirm the folder is C:\xampp\htdocs\event_registration and use the exact URL above.
- Blank/older page: ensure Apache is running and PHP is enabled in XAMPP; check Apache's error log in the XAMPP Control Panel.
