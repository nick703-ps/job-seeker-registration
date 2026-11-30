# Job Seeker Registration

A PHP application that collects a job seeker's name, email, phone, experience, education, and short bio. The server validates each submission and stores it in MariaDB using a prepared statement.

## Run locally

1. Start MariaDB or MySQL and run [database/schema.sql](database/schema.sql). Use a database account with permission to insert into the job_seekers table.
2. Set DB_USER and DB_PASSWORD in your terminal. DB_HOST defaults to 127.0.0.1, DB_PORT to 3306, and DB_NAME to job_seeker_registration.
3. Start the PHP development server from the repository folder.

       php -S 127.0.0.1:8000

4. Open [the registration form](http://127.0.0.1:8000/jobseekerform.html) and submit sample details.

The app requires PHP 8.1 or newer with mysqli enabled. Keep database credentials in your local environment.
