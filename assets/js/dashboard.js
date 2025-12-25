/**
 * CONVERGE - Dashboard UI Helpers
 * This file contains ONLY UI effects.
 * No backend logic, no data changes.
 */

// Highlight active links
document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll("a");

    links.forEach(link => {
        if (link.href === window.location.href) {
            link.style.color = "#4f46e5";
            link.style.fontWeight = "bold";
        }
    });
});

// Simple confirmation helper
function confirmAction(message) {
    return confirm(message || "Are you sure?");
}
