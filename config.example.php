<?php

// Database configuration example

$pdo = new PDO(
    "mysql:host=localhost;dbname=my_website;charset=utf8mb4",
    "YOUR_DATABASE_USER",
    "YOUR_DATABASE_PASSWORD",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);