
<?php
// ============================================================
// SENGEVASK APP - REGISTER BED AS WASHED
// ============================================================

header("Content-Type: application/json; charset=UTF-8");

try {

    // --------------------------------------------------------
// Connect to database
// --------------------------------------------------------

require_once "config.php";

    // --------------------------------------------------------
    // Get bed ID from JavaScript
    // --------------------------------------------------------

    $bedId = trim($_POST["bed_id"] ?? "");


    // --------------------------------------------------------
    // Validate bed ID
    // Must contain exactly five digits
    // --------------------------------------------------------

    if (!preg_match('/^[0-9]{5}$/', $bedId)) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Ugyldig seng-ID."
        ]);

        exit;
    }


    // --------------------------------------------------------
    // Check that the bed exists
    // --------------------------------------------------------

    $check = $pdo->prepare("
        SELECT bed_id
        FROM beds
        WHERE bed_id = ?
    ");

    $check->execute([$bedId]);

    if (!$check->fetch()) {

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Sengen finnes ikke i databasen."
        ]);

        exit;
    }


    // --------------------------------------------------------
    // Update washing date
    // Set last_washed_at to the current date and time
    // --------------------------------------------------------

    $stmt = $pdo->prepare("
        UPDATE beds
        SET last_washed_at = CURRENT_TIMESTAMP
        WHERE bed_id = ?
    ");

    $stmt->execute([$bedId]);


    // --------------------------------------------------------
    // Return success response
    // --------------------------------------------------------

    echo json_encode([
        "success" => true,
        "message" => "Sengen er registrert som vasket!"
    ]);

} catch (PDOException $error) {

    // Return an error if the database operation fails
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Kunne ikke oppdatere vaskestatus."
    ]);
}
