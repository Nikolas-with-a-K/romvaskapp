<?php
// ==========================================
// RENHOLDSAPP - LEADER PAGE
// ==========================================
 
session_start();
 
// Only logged-in leaders may see this page
if (($_SESSION["role"] ?? "") !== "leader" || empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}
 
require_once "config.php";
 
function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
 
// One-time message (shown after redirect)
$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);
 
try {
 
    // ==========================================
    // HANDLE FORMS (add room / assign room)
    // ==========================================
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
 
        // ---------- Add a new room ----------
        if (isset($_POST["add_room"])) {
 
            $newRoomId = trim($_POST["new_room_id"] ?? "");
 
            if (!preg_match('/^[0-9]{4}$/', $newRoomId)) {
 
                $_SESSION["flash"] = "Rom-ID må bestå av nøyaktig 4 tall.";
 
            } else {
 
                $stmt = $pdo->prepare("INSERT IGNORE INTO room (room_id) VALUES (?)");
                $stmt->execute([$newRoomId]);
 
                $_SESSION["flash"] = $stmt->rowCount()
                    ? "Rom $newRoomId er lagt til."
                    : "Rom $newRoomId finnes allerede.";
            }
        }
 
        // ---------- Assign a room to a washer ----------
        if (isset($_POST["assign"])) {
 
            $roomId = trim($_POST["room_id"] ?? "");
            $washerId = filter_var($_POST["washer_id"] ?? "", FILTER_VALIDATE_INT);
 
            if ($roomId === "" || !$washerId) {
 
                $_SESSION["flash"] = "Velg både rom og vasker.";
 
            } else {
 
                // Is the room already assigned to someone?
                $stmt = $pdo->prepare("
                    SELECT 1
                    FROM wash_assignment
                    WHERE room_id = ?
                      AND status IN ('assigned', 'in_progress')
                    LIMIT 1
                ");
                $stmt->execute([$roomId]);
 
                if ($stmt->fetchColumn()) {
 
                    $_SESSION["flash"] = "Rom $roomId er allerede tildelt.";
 
                } else {
 
                    // Is it a real washer?
                    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE id = ? AND role = 'washer'");
                    $stmt->execute([$washerId]);
 
                    if (!$stmt->fetchColumn()) {
 
                        $_SESSION["flash"] = "Fant ikke vaskeren.";
 
                    } else {
 
                        $stmt = $pdo->prepare("
                            INSERT INTO wash_assignment (room_id, washer_id, status)
                            VALUES (:room_id, :washer_id, 'assigned')
                        ");
                        $stmt->execute([
                            ":room_id" => $roomId,
                            ":washer_id" => $washerId
                        ]);
 
                        $_SESSION["flash"] = "Rom $roomId er tildelt.";
                    }
                }
            }
        }
 
        // Redirect so a refresh doesn't submit the form again
        header("Location: leader.php");
        exit;
    }
 
    // ==========================================
    // FETCH ALL ROOMS (one row per room)
    // Rooms without an active assignment come first
    // ==========================================
    $stmt = $pdo->query("
        SELECT
            r.room_id,
            r.last_washed_at,
            (DATE(r.last_washed_at) = CURDATE()) AS washed_today,
            wa.id AS assignment_id,
            wa.status AS assignment_status,
            wa.assigned_at,
            u.first_name,
            u.last_name
        FROM room r
        LEFT JOIN wash_assignment wa ON r.room_id = wa.room_id
            AND wa.status IN ('assigned', 'in_progress')
        LEFT JOIN users u ON wa.washer_id = u.id
        ORDER BY (wa.id IS NOT NULL), r.room_id
    ");
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
    // ==========================================
    // FETCH ALL WASHERS (for the dropdown)
    // ==========================================
    $stmt = $pdo->query("
        SELECT id, first_name, last_name
        FROM users
        WHERE role = 'washer'
        ORDER BY first_name, last_name
    ");
    $washers = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
} catch (PDOException $error) {
    die("Kunne ikke hente rom fra databasen.");
}
 
// Rooms that can still be assigned
$freeRooms = array_filter($rooms, fn($room) => !$room["assignment_id"]);
 
// Numbers for the summary
$assignedCount = count($rooms) - count($freeRooms);
$washedTodayCount = count(array_filter($rooms, fn($room) => $room["washed_today"]));
 
$statusText = [
    "assigned" => "Tildelt",
    "in_progress" => "Pågår",
];
?>
 
<!DOCTYPE html>
<html lang="no">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROMVASK - Leder</title>
    <link rel="stylesheet" href="style.css?v=8">
</head>
 
<body>
 
<main class="container">
 
    <h1>Leder</h1>
    <p>Innlogget som <strong><?= h($_SESSION["name"] ?? "") ?></strong></p>
    <p>Oversikt over alle rom og vaskere.</p>
 
    <p>
        <a href="logout.php">Logg ut</a>
    </p>
 
    <?php if ($flash !== ""): ?>
        <p role="status" aria-live="polite"><strong><?= h($flash) ?></strong></p>
    <?php endif; ?>
 
    <!-- ASSIGNMENT FORM -->
    <div class="assignment-form">
        <h2>Tildel rom til vasker</h2>
 
        <?php if (count($freeRooms) === 0): ?>
 
            <p>Alle rom er tildelt (eller ingen rom er lagt til ennå).</p>
 
        <?php elseif (count($washers) === 0): ?>
 
            <p>Ingen vaskere er registrert ennå.</p>
 
        <?php else: ?>
 
            <form method="POST" action="">
                <label for="room_id">Velg rom:</label>
                <select name="room_id" id="room_id" required>
                    <?php foreach ($freeRooms as $room): ?>
                        <option value="<?= h($room["room_id"]) ?>">
                            Rom <?= h($room["room_id"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
 
                <label for="washer_id">Velg vasker:</label>
                <select name="washer_id" id="washer_id" required>
                    <option value="">-- Velg vasker --</option>
                    <?php foreach ($washers as $washer): ?>
                        <option value="<?= (int)$washer["id"] ?>">
                            <?= h($washer["first_name"] . " " . $washer["last_name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
 
                <button type="submit" name="assign">Tildel rom</button>
            </form>
 
        <?php endif; ?>
    </div>
 
    <!-- ADD ROOM FORM -->
    <div class="assignment-form">
        <h2>Legg til rom</h2>
        <form method="POST" action="">
            <label for="new_room_id">Rom-ID (4 tall):</label>
            <input
                type="text"
                id="new_room_id"
                name="new_room_id"
                placeholder="F.eks. 1001"
                minlength="4"
                maxlength="4"
                pattern="[0-9]{4}"
                inputmode="numeric"
                required
            >
            <button type="submit" name="add_room">Legg til rom</button>
        </form>
    </div>
 
    <?php if (count($rooms) === 0): ?>
 
        <p>Ingen rom er registrert ennå.</p>
 
    <?php else: ?>
 
        <p>
            Totalt registrerte rom: <strong><?= count($rooms) ?></strong><br>
            Tildelt nå: <strong><?= $assignedCount ?></strong><br>
            Vasket i dag: <strong><?= $washedTodayCount ?></strong>
        </p>
 
        <div class="room-list">
 
            <?php foreach ($rooms as $room): ?>
 
                <?php
                if ($room["assignment_id"]) {
                    $color = "yellow";
                } elseif ($room["washed_today"]) {
                    $color = "green";
                } else {
                    $color = "red";
                }
                ?>
 
                <div class="room-item <?= $color ?>">
 
                    <div class="room-summary">
                        <span>Rom <?= h($room["room_id"]) ?></span>
                        <span>
                            <?php if ($room["assignment_id"]): ?>
                                <?= h($statusText[$room["assignment_status"]] ?? $room["assignment_status"]) ?>
                            <?php elseif ($room["washed_today"]): ?>
                                Vasket i dag
                            <?php else: ?>
                                Ikke tildelt
                            <?php endif; ?>
                        </span>
                    </div>
 
                    <p>
                        <?php if ($room["assignment_id"]): ?>
                            Tildelt: <?= h($room["first_name"] . " " . $room["last_name"]) ?>
                        <?php else: ?>
                            Venter på tildeling
                        <?php endif; ?>
                    </p>
 
                    <details>
                        <summary>Mer info</summary>
                        <p>
                            <strong>Sist vasket:</strong>
                            <?= $room["last_washed_at"] ? h($room["last_washed_at"]) : "Aldri" ?>
                        </p>
                        <?php if ($room["assignment_id"]): ?>
                            <p>
                                <strong>Tildelt tidspunkt:</strong>
                                <?= h($room["assigned_at"]) ?>
                            </p>
                        <?php endif; ?>
                    </details>
 
                </div>
 
            <?php endforeach; ?>
 
        </div>
 
    <?php endif; ?>
 
</main>
 
</body>
</html>
 