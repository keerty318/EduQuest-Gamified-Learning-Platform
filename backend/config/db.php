<?php
// EduQuest - Local and Cloud MySQL connection

$host = getenv("DB_HOST") ?: "127.0.0.1";
$port = getenv("DB_PORT") ?: 3306;
$dbname = getenv("DB_NAME") ?: "eduquest";
$username = getenv("DB_USER") ?: "eduquest";
$password = getenv("DB_PASSWORD") ?: "eduquest";

$options = array(
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
);

// Enable TLS for cloud database
if ($host !== "127.0.0.1" && $host !== "localhost") {

    $options[PDO::MYSQL_ATTR_SSL_CA] =
        getenv("DB_SSL_CA") ?: "/etc/ssl/certs/ca-certificates.crt";

    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );

} catch (PDOException $e) {

    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");

    echo json_encode(array(
        "ok" => false,
        "error" => "Database connection failed."
    ));

    exit;
}
?>