
<?php
// ============================================================
// SENGEVASK APP - GET BED
// Search for a bed and its washing status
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
            "message" => "Sengens ID må bestå av nøyaktig 5 tall."
        ]);

        exit;
    }


    // --------------------------------------------------------
    // Search for registered bed
    // --------------------------------------------------------

    $stmt = $pdo->prepare("
        SELECT bed_id, created_at, last_washed_at
        FROM beds
        WHERE bed_id = ?
    ");

    $stmt->execute([$bedId]);

    $bed = $stmt->fetch(PDO::FETCH_ASSOC);


    // --------------------------------------------------------
    // Return bed information
    // --------------------------------------------------------

    if ($bed) {

        echo json_encode([
            "success" => true,
            "exists" => true,
            "bed" => $bed
        ]);

    } else {

        echo json_encode([
            "success" => true,
            "exists" => false,
            "message" => "Sengen finnes ikke i databasen."
        ]);
    }

} catch (PDOException $error) {

    // Return an error if the database operation fails
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Databasefeil."
    ]);
}
