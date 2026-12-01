# Mini LMS - Secure Web Application

## Local Setup (XAMPP)
1. Start Apache and MySQL in XAMPP.
2. Create a database named `lms_db` in phpMyAdmin and import `database.sql`.
3. Copy `.env.example` to `.env` and set your database credentials.
4. Run `composer install` from the project root if dependencies are not installed.
5. Open `http://localhost/Basic-LMS--main/public/`.

## Deploying to Railway
1. Push this project to a GitHub repository and create a Railway project from it. Railway uses the included `Dockerfile` and serves the `public/` directory.
2. Add a Railway MySQL database. In the PHP service's Variables, add `MYSQL_PRIVATE_URL` with the reference value `${{ MySQL.MYSQL_PRIVATE_URL }}` (replace `MySQL` with the actual database service name). Alternatively, reference `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, and `MYSQLPASSWORD`; the app supports both formats.
3. Import `database.sql` into the Railway database using a MySQL client and the connection details from the database service. The app does not create tables automatically.
4. Deploy the service. Railway's generated domain opens the login page.
5. To retain uploaded course files and profile images across redeploys, add a Railway Volume mounted at `/var/www/html/uploads`.

Do not set production database credentials in `.env` or commit them; configure them in Railway Variables.

## Security Features Implemented
- PDO Prepared Statements (SQL Injection Prevention)
- Bcrypt Password Hashing
- HttpOnly + SameSite Session Cookies
- CSRF Token Validation
- RBAC Middleware (Teacher vs Student)
- XSS Output Encoding (htmlspecialchars)
- No-Cache Headers on Auth Pages
- Secure Logout (Cookie Deletion + Session Destruction)

## Live Demo Scenarios
1. SQL Injection Attempt: Login with `' OR '1'='1' --`
2. XSS Attempt: Create course with `<script>alert('XSS')</script>` title
3. RBAC Test: Student accessing `/create_course.php` returns 403.
