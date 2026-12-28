<?php
// On shared hosting, create db.local.php beside this file with the credentials.
// On local development, use DB_HOST, DB_USER, DB_PASS and DB_NAME environment variables.
// Never commit real database credentials.

error_reporting(E_ALL);
ini_set('display_errors', '0');

$localConfig = __DIR__ . '/db.local.php';
if (is_file($localConfig)) {
    require $localConfig; // Defines $host, $user, $password and $dbname.
} else {
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
    $dbname = getenv('DB_NAME') ?: 'thewhisperingspoon';
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    error_log('The Whispering Spoon database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('The website is temporarily unable to connect to its database. Please try again later.');
}

mysqli_set_charset($conn, 'utf8mb4');
