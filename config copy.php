
<?php
// ============================================================
// SENGEVASK APP - DATABASE CONFIGURATION
// ============================================================


// ------------------------------------------------------------
// Connect to the MySQL database
// ------------------------------------------------------------

$pdo = new PDO(
    "mysql:host=localhost;dbname=my_website;charset=utf8mb4",
    "root",
    "",
    [
        // Enable database error reporting
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        // Return database rows as associative arrays by default
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);