// ============================================================
// BED SEARCH AND REGISTRATION
// ============================================================
import { pendingBedId, setPendingBedId } from "./shared.js";
// ============================================================
// BED SEARCH ELEMENTS
// ============================================================
const manualBedForm = document.getElementById("manual-bed-form");
const manualBedInput = document.getElementById("manual-bed-id");
const lookupMessage = document.getElementById("bed-lookup-message");
const registerSection = document.getElementById("register-bed-section");
const registerButton = document.getElementById("register-bed-button");
const bedResult = document.getElementById("bed-result");
const bedDisplay = document.getElementById("bed-id");
const bedCreated = document.getElementById("bed-created");
const washStatus = document.getElementById("wash-status");
const washStatusTitle = document.getElementById("wash-status-title");
const washStatusMessage = document.getElementById("wash-status-message");
// ============================================================
// WASHING STATUS CALCULATION
// ============================================================
function showWashStatus(lastWashedAt) {
    if (!washStatus || !washStatusTitle || !washStatusMessage) {
        return;
    }
    const dateParts = lastWashedAt.replace(" ", "T");
    const washedDate = new Date(dateParts);
    if (Number.isNaN(washedDate.getTime())) {
        washStatusTitle.textContent = "Ukjent status";
        washStatusMessage.textContent = "Kunne ikke lese vaskedatoen.";
        washStatus.className = "wash-status black";
        return;
    }
    const now = new Date();
    const difference = now.getTime() - washedDate.getTime();
    const daysPassed = Math.max(0, Math.floor(difference / 86400000));
    washStatus.className = "wash-status";
    if (daysPassed < 12) {
        washStatus.classList.add("green");
        washStatusTitle.textContent = "Grønn - Enkel vask";
        washStatusMessage.textContent =
            "under 12 dager: senga trenger bare enkel vask";
    }
    else if (daysPassed <= 14) {
        washStatus.classList.add("orange");
        washStatusTitle.textContent = "Oransje - Grundig vask";
        washStatusMessage.textContent =
            "12-14 dager: senga bør sendes til grundig vask.";
    }
    else {
        washStatus.classList.add("red");
        washStatusTitle.textContent = "Rød - Forsinket";
        washStatusMessage.textContent =
            "15+: grundig vask forsinket";
    }
}
// ============================================================
// DISPLAY BED INFORMATION
// ============================================================
function displayBed(bedId, lastWashedAt) {
    if (!bedResult ||
        !bedDisplay ||
        !bedCreated ||
        !washStatus ||
        !washStatusTitle ||
        !washStatusMessage) {
        return;
    }
    bedResult.removeAttribute("hidden");
    bedDisplay.textContent = bedId;
    if (lastWashedAt) {
        bedCreated.textContent = lastWashedAt;
        showWashStatus(lastWashedAt);
    }
    else {
        bedCreated.textContent = "Ikke registrert";
        washStatus.className = "wash-status black";
        washStatusTitle.textContent = "Ikke registrert";
        washStatusMessage.textContent = "ikke registrert";
    }
}
// ============================================================
// SEARCH FOR A BED IN THE DATABASE
// ============================================================
export async function lookupBed(bedId) {
    bedId = bedId.trim();
    if (!lookupMessage ||
        !registerSection ||
        !bedResult ||
        !bedDisplay ||
        !bedCreated ||
        !washStatus ||
        !washStatusTitle ||
        !washStatusMessage) {
        return;
    }
    if (!/^[0-9]{5}$/.test(bedId)) {
        lookupMessage.textContent =
            "Sengens ID må bestå av nøyaktig 5 tall.";
        return;
    }
    setPendingBedId("");
    lookupMessage.textContent = "Søker etter sengen...";
    registerSection.setAttribute("hidden", "");
    bedResult.setAttribute("hidden", "");
    try {
        const formData = new FormData();
        formData.append("bed_id", bedId);
        const response = await fetch("get_bed.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || "Kunne ikke søke etter sengen.");
        }
        if (result.exists && result.bed) {
            lookupMessage.textContent = "Sengen ble funnet.";
            displayBed(result.bed.bed_id, result.bed.last_washed_at);
        }
        else {
            lookupMessage.textContent = "Sengen finnes ikke i databasen.";
            setPendingBedId(bedId);
            displayBed(bedId, null);
            registerSection.removeAttribute("hidden");
        }
    }
    catch (error) {
        lookupMessage.textContent =
            error instanceof Error
                ? error.message
                : "En ukjent feil oppstod.";
    }
}
// ============================================================
// MANUAL BED ID ENTRY
// ============================================================
if (manualBedForm && manualBedInput) {
    manualBedForm.addEventListener("submit", (event) => {
        event.preventDefault();
        const enteredBedId = manualBedInput.value.trim();
        void lookupBed(enteredBedId);
    });
}
// ============================================================
// REGISTER A NEW BED
// ============================================================
if (registerButton) {
    registerButton.addEventListener("click", async () => {
        if (!lookupMessage) {
            return;
        }
        // The shared variable is imported in the next integration step.
        const bedIdToRegister = pendingBedId;
        if (!bedIdToRegister) {
            return;
        }
        registerButton.disabled = true;
        lookupMessage.textContent = "Registrerer sengen...";
        try {
            const formData = new FormData();
            formData.append("bed_id", bedIdToRegister);
            const response = await fetch("register_bed.php", {
                method: "POST",
                body: formData
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || "Kunne ikke registrere sengen.");
            }
            setPendingBedId("");
            lookupMessage.textContent = "Sengen er registrert!";
            await lookupBed(bedIdToRegister);
        }
        catch (error) {
            lookupMessage.textContent =
                error instanceof Error
                    ? error.message
                    : "En ukjent feil oppstod.";
        }
        finally {
            registerButton.disabled = false;
        }
    });
}
