// ============================================================
// SHARED DATA AND VARIABLES
// Used by multiple TypeScript files
// ============================================================
// Remember the bed that needs to be registered
export let pendingBedId = "";
// Update the bed waiting for registration
export function setPendingBedId(bedId) {
    pendingBedId = bedId;
}
