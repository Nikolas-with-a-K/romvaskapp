// ============================================================
// WASHING FEATURE
// ============================================================
import { lookupBed } from "./bed-search.js";
// Washing button
const washBedButton = document.getElementById("wash-bed-button");
const washSaveMessage = document.getElementById("wash-save-message");
// ============================================================
// REGISTER A BED AS WASHED
// ============================================================
washBedButton?.addEventListener("click", async () => {
    const bedIdElement = document.getElementById("bed-id");
    const bedId = bedIdElement?.textContent?.trim() ?? "";
    if (!/^[0-9]{5}$/.test(bedId)) {
        if (washSaveMessage) {
            washSaveMessage.textContent = "Ugyldig seng-ID.";
        }
        return;
    }
    washBedButton.disabled = true;
    if (washSaveMessage) {
        washSaveMessage.textContent = "Registrerer vask...";
    }
    try {
        const response = await fetch("wash_bed.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: new URLSearchParams({
                bed_id: bedId
            })
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || "Kunne ikke registrere vask.");
        }
        if (washSaveMessage) {
            washSaveMessage.textContent =
                "Sengen er registrert som vasket!";
        }
        // Look up the bed again to refresh its washing status.
        await lookupBed(bedId);
    }
    catch (error) {
        if (washSaveMessage) {
            washSaveMessage.textContent =
                error instanceof Error
                    ? error.message
                    : "Noe gikk galt.";
        }
    }
    finally {
        washBedButton.disabled = false;
    }
});
