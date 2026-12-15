// ==========================================
// LEADER PAGE - BED DETAILS
// ==========================================
// Find all clickable beds on the leader page
const leaderBeds = document.querySelectorAll("[data-bed-toggle]");
// Add a click event to each bed
leaderBeds.forEach((bed) => {
    bed.addEventListener("click", () => {
        // Find the details belonging to this bed
        const details = bed.querySelector(".bed-details");
        // Open or close the details
        if (details) {
            details.hidden = !details.hidden;
        }
    });
});
export {};
