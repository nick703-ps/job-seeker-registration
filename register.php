<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

function reply(int $status, string $message): never
{
    http_response_code($status);
    exit($message);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    reply(405, 'Please submit the job seeker registration form.');
}

$limits = [
    'name' => 100,
    'email' => 254,
    'phone' => 30,
    'experience' => 100,
    'education' => 180,
    'bio' => 4000,
];
$fields = [];
foreach ($limits as $field => $limit) {
    $input = $_POST[$field] ?? '';
    if (!is_string($input)) {
        reply(422, "Please enter a valid value for $field.");
    }
    $value = trim($input);
    if (strlen($value) > $limit || preg_match('//u', $value) !== 1) {
        reply(422, "Please enter a valid value for $field.");
    }
    $fields[$field] = $value;
}
if ($fields['name'] === '') {
    reply(422, 'Please enter your name.');
}
if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
    reply(422, 'Please enter a valid email address.');
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = (int) (getenv('DB_PORT') ?: '3306');
$database = getenv('DB_NAME') ?: 'job_seeker_registration';
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

if ($user === false || $user === '' || $port < 1 || $port > 65535) {
    reply(503, 'Registration is temporarily unavailable.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $connection = new mysqli($host, $user, $password === false ? '' : $password, $database, $port);
    $connection->set_charset('utf8mb4');
    $statement = $connection->prepare(
        'INSERT INTO job_seekers (name, email, phone, experience, education, bio) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $statement->bind_param(
        'ssssss',
        $fields['name'],
        $fields['email'],
        $fields['phone'],
        $fields['experience'],
        $fields['education'],
        $fields['bio']
    );
    $statement->execute();
    $statement->close();
    $connection->close();
} catch (mysqli_sql_exception $exception) {
    error_log('Registration database request failed with code ' . $exception->getCode());
    reply(503, 'Registration is temporarily unavailable. Please try again later.');
}

reply(201, 'Registration successful!');
