CREATE DATABASE IF NOT EXISTS job_seeker_registration
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE job_seeker_registration;

CREATE TABLE IF NOT EXISTS job_seekers (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    experience VARCHAR(100) NOT NULL,
    education VARCHAR(180) NOT NULL,
    bio TEXT NOT NULL
);
