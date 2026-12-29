<?php
// Centralized database configuration for local (XAMPP) and production (Render + Cloud MySQL).
// Supports either DATABASE_URL / MYSQL_URL or individual DB_HOST / DB_PORT / DB_USER / DB_PASS / DB_NAME env vars.

if (getenv('APP_ENV') === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

mysqli_report(MYSQLI_REPORT_OFF);

$dbUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL') ?: '';
if ($dbUrl !== '') {
    $parts = parse_url($dbUrl);
    $dbHost = $parts['host'] ?? 'localhost';
    $dbPort = isset($parts['port']) ? (int) $parts['port'] : 3306;
    $dbUser = isset($parts['user']) ? urldecode($parts['user']) : 'root';
    $dbPass = isset($parts['pass']) ? urldecode($parts['pass']) : '';
    $dbName = isset($parts['path']) ? ltrim($parts['path'], '/') : 'bakery_db';
} else {
    $dbHost = getenv('DB_HOST') ?: 'localhost';
    $dbPort = (int) (getenv('DB_PORT') ?: 3306);
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPassEnv = getenv('DB_PASS');
    $dbPass = ($dbPassEnv === false) ? '' : $dbPassEnv;
    $dbName = getenv('DB_NAME') ?: 'bakery_db';
}

$conn = mysqli_init();
if (!$conn) {
    error_log('Database initialization failed.');
    http_response_code(500);
    exit('Database initialization failed.');
}

$useSsl = filter_var(getenv('DB_SSL') ?: 'false', FILTER_VALIDATE_BOOLEAN);
$sslCa = getenv('DB_SSL_CA') ?: '';
$flags = 0;

if ($useSsl || $sslCa !== '') {
    if ($sslCa !== '' && is_file($sslCa)) {
        $conn->ssl_set(null, null, $sslCa, null, null);
    } elseif ($sslCa !== '' && str_contains($sslCa, 'BEGIN CERTIFICATE')) {
        $tmpCa = sys_get_temp_dir() . '/crumbcorner_db_ca.pem';
        if (!is_file($tmpCa) || file_get_contents($tmpCa) !== $sslCa) {
            file_put_contents($tmpCa, $sslCa);
        }
        $conn->ssl_set(null, null, $tmpCa, null, null);
    } else {
        $caBundle = '/etc/ssl/certs/ca-certificates.crt';
        if (is_file($caBundle)) {
            $conn->ssl_set(null, null, $caBundle, null, null);
        }
    }
    $flags = MYSQLI_CLIENT_SSL;
}

$connected = @$conn->real_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort, null, $flags);

if (!$connected) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Database connection failed. Please check database environment variables.');
}

$conn->set_charset('utf8mb4');
