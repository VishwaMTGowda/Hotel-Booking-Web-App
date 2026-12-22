# Hotel-Booking-Web-App

A PHP and MySQL hotel booking web application.

## Requirements

- Windows
- XAMPP (Apache, PHP, and MariaDB/MySQL), or an equivalent PHP/MySQL setup
- A web browser

## Run the project with XAMPP

1. Install XAMPP.
2. Copy the project folder `Hotel` into XAMPP's `htdocs` directory:

   ```text
   C:\xampp\htdocs\Hotel
   ```

   If XAMPP is installed elsewhere, use that installation's `htdocs` directory.

3. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.

4. Open phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

5. Create a database named `hotel`.
6. Select the `hotel` database, open **Import**, choose `Hotel/hotel.sql`, and start the import.

   The SQL file assumes the `hotel` database already exists, so create/select it before importing.

7. Verify that `Hotel/connection.php` has the same credentials as your MySQL installation:

   ```php
   $dbhost = "localhost";
   $dbuser = "root";
   $dbpass = "";
   $dbname = "hotel";
   ```

   For a standard XAMPP installation, these values are normally correct. Change `$dbuser` or `$dbpass` if you configured MySQL differently.

8. Open the application:

   ```text
   http://localhost/Hotel/index1.php
   ```

   `index1.php` is the login entry page. Successful login redirects to `home.php`.

## Run with PHP's built-in server

MySQL/MariaDB must already be running and PHP's `mysqli` extension must be enabled.

From the project directory:

```powershell
cd "D:\1st_SEM_MCA\Web Programming\Hotel-Booking-Web-App\Hotel"
php -S localhost:8000
```

Then open:

```text
http://localhost:8000/index1.php
```

Check your PHP setup with:

```powershell
php --version
php -m | Select-String mysqli
```

If `mysqli` is missing, enable `extension=mysqli` in the `php.ini` used by PHP and restart Apache/PHP.

## Troubleshooting

- **Unknown database 'hotel'**: create the `hotel` database before importing `hotel.sql`.
- **Connection refused**: confirm MySQL/MariaDB is running.
- **Access denied**: verify the username/password in `connection.php`.
- **404 or page not found**: confirm the project is located at `htdocs\Hotel`, or update your web-server document root.
- **Blank page**: check Apache/PHP logs or enable PHP error display temporarily.
