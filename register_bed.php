
<?php
// ============================================================
// SENGEVASK APP - REGISTER NEW BED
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
    // Register new bed
    // last_washed_at automatically gets the current date
    // --------------------------------------------------------

    $stmt = $pdo->prepare("
        INSERT INTO beds (bed_id, last_washed_at)
        VALUES (?, CURRENT_TIMESTAMP)
    ");

    $stmt->execute([$bedId]);


    // --------------------------------------------------------
    // Return success response
    // --------------------------------------------------------

    echo json_encode([
        "success" => true,
        "message" => "Sengen er registrert!",
        "bed" => [
            "bed_id" => $bedId,
            "last_washed_at" => date("Y-m-d H:i:s")
        ]
    ]);

} catch (PDOException $error) {

    // --------------------------------------------------------
    // Handle duplicate bed IDs
    // --------------------------------------------------------

    if ($error->getCode() === "23000") {

        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "Denne sengen er allerede registrert."
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Kunne ikke registrere sengen."
        ]);
    }
}
