// ============================================================
// HOMEPAGE: USER ROLE SELECTION
// ============================================================
const nurseButton = document.getElementById("nurse-acount");
const washerButton = document.getElementById("washer-acount");
const leaderButton = document.getElementById("leader-acount");
const nameFormSection = document.getElementById("name-form");
const userForm = document.getElementById("user-form");
const firstNameInput = document.getElementById("first-name");
const lastNameInput = document.getElementById("last-name");
const nameMessage = document.getElementById("message");
const continueWasherButton = document.getElementById("continue-washer");
// Nurse page navigation
nurseButton?.addEventListener("click", () => {
    window.location.href = "nurse.php";
});
// Leader page navigationS
leaderButton?.addEventListener("click", () => {
    window.location.href = "leader.php";
});
// Show the name form for washer employees
washerButton?.addEventListener("click", () => {
    // Always show the login form
    if (nameFormSection) {
        nameFormSection.removeAttribute("hidden");
    }
    const savedFirstName = localStorage.getItem("first_name");
    const savedLastName = localStorage.getItem("last_name");
    if (savedFirstName && savedLastName) {
        if (nameMessage) {
            nameMessage.textContent = "Du har blitt husket!";
        }
        if (continueWasherButton) {
            continueWasherButton.disabled = false;
        }
    }
    else {
        if (nameMessage) {
            nameMessage.textContent = "";
        }
        if (continueWasherButton) {
            continueWasherButton.disabled = true;
        }
    }
});
// Save employee name
if (userForm &&
    firstNameInput &&
    lastNameInput &&
    nameMessage &&
    continueWasherButton) {
    userForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();
        if (!firstName || !lastName) {
            nameMessage.textContent = "Skriv inn både fornavn og etternavn.";
            return;
        }
        const formData = new FormData();
        formData.append("first_name", firstName);
        formData.append("last_name", lastName);
        try {
            nameMessage.textContent = "Lagrer navn...";
            const response = await fetch("save_user.php", {
                method: "POST",
                body: formData
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || "Kunne ikke lagre navnet.");
            }
            localStorage.setItem("first_name", firstName);
            localStorage.setItem("last_name", lastName);
            nameMessage.textContent = "Navnet er lagret!";
            continueWasherButton.disabled = false;
        }
        catch (error) {
            nameMessage.textContent =
                error instanceof Error
                    ? error.message
                    : "En ukjent feil oppstod.";
        }
    });
}
// Continue to washer page
continueWasherButton?.addEventListener("click", () => {
    const firstName = localStorage.getItem("first_name");
    const lastName = localStorage.getItem("last_name");
    if (firstName && lastName) {
        window.location.href = "washer.php";
    }
});
export {};
