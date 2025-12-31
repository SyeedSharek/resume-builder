I want to create a full web-based installer for a Laravel application **without using any external packages**. The installer should be a **single-page wizard** that does the following:

1. Shows a **welcome message** with instructions.
2. Collects all installation data in **one form**:
   - Database credentials (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
   - Admin user creation (name, email, password, password_confirmation)
   - Email credentials (MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION)
3. On form submission, the installer should:
   - Create a `.env` file if it doesn’t exist
   - Update the `.env` file with database and email credentials
   - Test database connection and show an error if it fails
   - Run Laravel migrations and seed default database\seeders\PermissionSeeder.php & database\seeders\RoleSeeder.php
   - Create the admin user with `is_admin = 1`
   - Create an `installed.lock` file to prevent re-running the installer
4. After installation, redirect to a **final success page** with a link to the login page.
5. The installer should use **Blade views**, **Artisan commands**, **DB facades**, and proper validation.
6. Provide **full code** for:
   - Routes (`routes/installer.php`)
   - Controller (`InstallerController.php`)
   - Seeder for default roles/settings (`database\seeders\PermissionSeeder.php & database\seeders\RoleSeeder.php`)
   - Blade views for welcome/installation form/final success page

Please generate the **complete working Laravel code** with comments explaining each step.
