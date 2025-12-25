/**
 * CONVERGE - Events UI Helpers
 * Frontend only (safe)
 */

document.addEventListener("DOMContentLoaded", () => {

    // Highlight event cards on hover
    const items = document.querySelectorAll("li");

    items.forEach(item => {
        item.style.transition = "background 0.2s ease";

        item.addEventListener("mouseenter", () => {
            item.style.background = "#f1f5f9";
        });

        item.addEventListener("mouseleave", () => {
            item.style.background = "#ffffff";
        });
    });

});

// Confirm before joining event
function confirmJoin() {
    return confirm("Do you want to join this event?");
}
