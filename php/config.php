<?php
// XAMPP defaults. Set the DB_* environment variables to use another server.
try {
    $con = mysqli_connect(
        getenv('DB_HOST') ?: 'localhost:3307',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '',
        getenv('DB_NAME') ?: 'IndoJourney'
    );
    $con->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Couldn't connect to the database");
}

const DUPLICATE_EMAIL = 1062;

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES);
}

// Returns [username, email, age], or null when a field is missing or invalid.
function read_profile() {
    $username = trim($_POST['username'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]);
    return $username !== '' && strlen($username) <= 200 && $email && $age ? [$username, $email, $age] : null;
}
