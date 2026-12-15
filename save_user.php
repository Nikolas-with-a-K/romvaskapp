
<?php

// ============================================================
// SENGEVASK APP - SAVE USER
// ============================================================

header('Content-Type: application/json; charset=utf-8');


// ------------------------------------------------------------
// Return JSON response
// ------------------------------------------------------------

function respond(bool $success, string $message, int $status = 200): void
{
    http_response_code($status);

    echo json_encode(
        [
            'success' => $success,
            'message' => $message
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit;
}


// ------------------------------------------------------------
// Check request method
// Only POST requests are allowed
// ------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Ugyldig forespørsel.', 405);
}


// ------------------------------------------------------------
// Get user information
// ------------------------------------------------------------

$firstName = trim((string)($_POST['first_name'] ?? ''));
$lastName = trim((string)($_POST['last_name'] ?? ''));


// ------------------------------------------------------------
// Validate user information
// ------------------------------------------------------------

if ($firstName === '' || $lastName === '') {
    respond(false, 'Skriv inn både fornavn og etternavn.', 400);
}

if (mb_strlen($firstName) > 50 || mb_strlen($lastName) > 50) {
    respond(false, 'Navnet kan ikke være lengre enn 50 tegn.', 400);
}


// ------------------------------------------------------------
// Database connection
// ------------------------------------------------------------

try {

    // Connect using the shared configuration file
    require_once "config.php";

    // --------------------------------------------------------
    // Save user in database
    // --------------------------------------------------------

    $stmt = $pdo->prepare(
        'INSERT INTO users (first_name, last_name)
         VALUES (:first_name, :last_name)'
    );

    $stmt->execute([
        ':first_name' => $firstName,
        ':last_name' => $lastName,
    ]);


    // --------------------------------------------------------
    // Return success response
    // --------------------------------------------------------

    respond(true, 'Navnet er lagret.');

} catch (PDOException $error) {

    // Log the database error for debugging
    error_log('Database error in save_user.php: ' . $error->getMessage());

    respond(
        false,
        'Kunne ikke lagre navnet i databasen. Kontroller databaseoppsettet.',
        500
    );
}
