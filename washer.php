
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sengevask - Sengevaskeriet</title>

    <!-- Connect the CSS file -->
    <link rel="stylesheet" href="style.css?v=8">
</head>

<body>

    <main class="container">

        <h1>Sengevaskeriet</h1>

        <p class="intro">
            Skann QR-koden eller skriv inn sengens ID.
        </p>

        <section class="panel">

            <!-- =====================================
                 OPTION 1: QR CODE SCANNER
            ====================================== -->

            <h2>Alternativ 1: Skann QR-kode</h2>

            <div id="qr-reader" class="qr-reader"></div>

            <p id="scan-message" role="status" aria-live="polite">
                Trykk på knappen for å starte skanneren.
            </p>

            <div class="button-row">

                <button type="button" id="start-scanner">
                    Start skanning
                </button>

                <button type="button" id="stop-scanner" disabled>
                    Stopp skanning
                </button>

            </div>

            <hr>

            <!-- =====================================
                 OPTION 2: MANUAL BED ID ENTRY
            ====================================== -->

            <h2>Alternativ 2: Skriv inn sengens ID</h2>

            <form id="manual-bed-form">

                <label for="manual-bed-id">
                    Sengens ID:
                </label>

                <input
                    type="text"
                    id="manual-bed-id"
                    placeholder="F.eks. 00123"
                    minlength="5"
                    maxlength="5"
                    pattern="[0-9]{5}"
                    inputmode="numeric"
                    required
                >

                <button type="submit">
                    Søk etter seng
                </button>

            </form>

            <!-- =====================================
                 LOOKUP MESSAGE
            ====================================== -->

            <p id="bed-lookup-message" role="status" aria-live="polite"></p>

            <!-- =====================================
                 REGISTER NEW BED
            ====================================== -->

            <section id="register-bed-section" hidden>

                <p>
                    Denne sengen finnes ikke i databasen.
                    Vil du registrere den?
                </p>

                <button type="button" id="register-bed-button">
                    Registrer ny seng
                </button>

            </section>

            <!-- =====================================
                 BED INFORMATION AND WASHING STATUS
            ====================================== -->

            <section id="bed-result" hidden>

                <hr>

                <h2>Valgt seng</h2>

                <p>
                    Sengens ID:
                    <strong id="bed-id"></strong>
                </p>

                <p>
                    Sist vasket:
                    <span id="bed-created"></span>
                </p>

                <!-- Washing status -->
                <div id="wash-status" class="wash-status">

                    <strong id="wash-status-title"></strong>

                    <p id="wash-status-message"></p>

                </div>

                <!-- Register completed washing -->
                <button type="button" id="wash-bed-button">
                    Registrer som vasket
                </button>

                <p id="wash-save-message" role="status" aria-live="polite"></p>

            </section>

        </section>

        <!-- Back to homepage -->
        <p>
            <a href="index.php">Tilbake til startsiden</a>
        </p>

    </main>

    <!-- QR scanner library -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <!-- Application JavaScript -->
   <script type="module" src="script.js?v=11"></script>
   
</body>
</html>
