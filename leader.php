
<?php
// ==========================================
// CALCULATE WASHING STATUS
// ==========================================

function getWashingStatus($lastWashed, $now)
{
    // Calculate complete days since last wash
    $washedDate = new DateTime($lastWashed);
    $days = (int)$washedDate->diff($now)->format("%a");

    // 15 days or more = RED
    if ($days >= 15) {
        return [
            "days_since_wash" => $days,
            "status" => "red",
            "status_text" => "Grundig vask forsinket",
            "priority" => 1
        ];

    // 12 to 14 days = YELLOW
    } elseif ($days >= 12) {
        return [
            "days_since_wash" => $days,
            "status" => "yellow",
            "status_text" => "Bør vaskes grundig",
            "priority" => 2
        ];

    // Less than 12 days = GREEN
    } else {
        return [
            "days_since_wash" => $days,
            "status" => "green",
            "status_text" => "Enkel vask",
            "priority" => 3
        ];
    }
}


try {
    // ==========================================
    // DATABASE CONNECTION
    // ==========================================

  // Connect using the shared configuration file
    require_once "config.php";


    // ==========================================
    // GET ALL REGISTERED BEDS
    // ==========================================

    // Fetch all beds from the database
    $stmt = $pdo->query("
        SELECT bed_id, created_at, last_washed_at
        FROM beds
    ");

    // Store the beds in an array
    $beds = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // ==========================================
    // CALCULATE WASHING STATUS
    // ==========================================

    // Get the current date and time once
    $now = new DateTime();

    // Calculate washing status for every bed
    foreach ($beds as &$bed) {
        $bed = array_merge(
            $bed,
            getWashingStatus($bed["last_washed_at"], $now)
        );
    }

    // Remove the reference after the loop
    unset($bed);


    // ==========================================
    // SORT BEDS BY PRIORITY
    // ==========================================

    // Red first, yellow second, green last
    usort($beds, function ($a, $b) {
        return $a["priority"] <=> $b["priority"];
    });

} catch (PDOException $error) {

    // Show an error if the database connection fails
    die("Kunne ikke hente senger fra databasen.");
}
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">

    <!-- Make the page work on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sengevask - Leder</title>

    <!-- Connect the CSS file -->
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body>

<main class="container">

    <h1>Leder</h1>

    <p>Oversikt over alle registrerte senger.</p>

    <!-- Link back to the homepage -->
    <p>
        <a href="index.php">Tilbake til startsiden</a>
    </p>

    <?php if (count($beds) === 0): ?>

        <!-- Message if no beds are registered -->
        <p>Ingen senger er registrert ennå.</p>

    <?php else: ?>

        <!-- Show total number of registered beds -->
        <p>
            Totalt registrerte senger:
            <strong><?= count($beds) ?></strong>
        </p>

        <!-- Container for all beds -->
        <div class="bed-list">

            <?php foreach ($beds as $bed): ?>

                <!-- Each bed gets a color based on its status -->
                <div
                    class="bed-item <?= htmlspecialchars($bed["status"]) ?>"
                    data-bed-toggle
                >

                    <!-- Short bed information -->
                    <div class="bed-summary">

                        <span>
                            Seng <?= htmlspecialchars($bed["bed_id"]) ?>
                        </span>

                        <span>
                            <?= $bed["days_since_wash"] ?> dager
                        </span>

                    </div>

                    <!-- Washing status -->
                    <p>
                        <?= htmlspecialchars($bed["status_text"]) ?>
                    </p>

                    <!-- Extra details, hidden until clicked -->
                    <div class="bed-details" hidden>

                        <p>
                            <strong>Seng ID:</strong>
                            <?= htmlspecialchars($bed["bed_id"]) ?>
                        </p>

                        <p>
                            <strong>Registrert:</strong>
                            <?= htmlspecialchars($bed["created_at"]) ?>
                        </p>

                        <p>
                            <strong>Sist vasket:</strong>
                            <?= htmlspecialchars($bed["last_washed_at"]) ?>
                        </p>

                        <p>
                            <strong>Dager siden vask:</strong>
                            <?= $bed["days_since_wash"] ?>
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <?= htmlspecialchars($bed["status_text"]) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<!-- Load the compiled JavaScript file -->
<script type="module" src="script.js?v=11"></script>

</body>
</html>
