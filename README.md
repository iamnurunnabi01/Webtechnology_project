# MediCare: run with XAMPP

1. Copy the "medicare" folder into C:\xampp\htdocs
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click Import, choose database.sql, then click Import (or Go).
Already imported an older database.sql? Import only update-settings.sql instead.
4. Open http://localhost/medicare/ and sign in:
   Email: admin@medicare.test
   Password: secret123

If your MySQL has a password or another username, change the line in model/db.php.

Folders: model (queries), view (pages), controller (form checks).
Edit, delete, cancel and status changes are not saved to the database yet.

Sign up: patients and doctors can create a view-only account with the email and phone saved by the admin.
Older database: import update-roles.sql once.
