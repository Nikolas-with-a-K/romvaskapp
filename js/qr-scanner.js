// ============================================================
// QR SCANNER
// ============================================================
import { lookupBed } from "./bed-search.js";
// Scanner elements
const qrReader = document.getElementById("qr-reader");
const startScannerButton = document.getElementById("start-scanner");
const stopScannerButton = document.getElementById("stop-scanner");
const scanMessage = document.getElementById("scan-message");
// Scanner instance
let scanner = null;
let scannerRunning = false;
// ============================================================
// START QR SCANNER
// ============================================================
if (qrReader &&
    startScannerButton &&
    stopScannerButton &&
    scanMessage) {
    startScannerButton.addEventListener("click", async () => {
        if (scannerRunning) {
            return;
        }
        if (typeof Html5Qrcode === "undefined") {
            scanMessage.textContent =
                "QR-skannerbiblioteket kunne ikke lastes.";
            return;
        }
        try {
            scanner = new Html5Qrcode("qr-reader");
            scanMessage.textContent = "Starter kameraet...";
            await scanner.start({ facingMode: "environment" }, {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            }, (decodedText) => {
                if (!scannerRunning) {
                    return;
                }
                scannerRunning = false;
                if (scanner) {
                    void scanner.stop().catch(() => {
                        // Ignore stop errors after a successful scan
                    });
                }
                startScannerButton.disabled = false;
                stopScannerButton.disabled = true;
                scanMessage.textContent =
                    "QR-koden ble skannet!";
                // Search for the scanned bed
                void lookupBed(decodedText);
            });
            scannerRunning = true;
            startScannerButton.disabled = true;
            stopScannerButton.disabled = false;
            scanMessage.textContent =
                "Skann QR-koden som hører til sengen.";
        }
        catch (error) {
            scannerRunning = false;
            startScannerButton.disabled = false;
            stopScannerButton.disabled = true;
            scanMessage.textContent =
                error instanceof Error
                    ? error.message
                    : "Kunne ikke starte kameraet.";
        }
    });
    // ========================================================
    // STOP QR SCANNER
    // ========================================================
    stopScannerButton.addEventListener("click", async () => {
        if (!scanner || !scannerRunning) {
            return;
        }
        try {
            await scanner.stop();
            scannerRunning = false;
            startScannerButton.disabled = false;
            stopScannerButton.disabled = true;
            scanMessage.textContent = "Skanneren er stoppet.";
        }
        catch (error) {
            scanMessage.textContent =
                "Kunne ikke stoppe skanneren.";
        }
    });
}
