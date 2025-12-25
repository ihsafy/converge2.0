/* ==============================
   CONVERGE - UI INTERACTIONS
   ============================== */

// Page fade-in
document.addEventListener("DOMContentLoaded", () => {
    document.body.style.opacity = 0;
    document.body.style.transition = "opacity 0.5s ease";
    setTimeout(() => {
        document.body.style.opacity = 1;
    }, 50);
});

// Button hover lift (for .btn)
document.querySelectorAll(".btn").forEach(btn => {
    btn.addEventListener("mouseenter", () => {
        btn.style.transform = "translateY(-2px)";
    });
    btn.addEventListener("mouseleave", () => {
        btn.style.transform = "translateY(0)";
    });
});

// Card hover effect
document.querySelectorAll(".card").forEach(card => {
    card.style.transition = "transform 0.25s ease, box-shadow 0.25s ease";
    card.addEventListener("mouseenter", () => {
        card.style.transform = "translateY(-4px)";
        card.style.boxShadow = "0 15px 30px rgba(0,0,0,0.12)";
    });
    card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0)";
        card.style.boxShadow = "0 10px 25px rgba(0,0,0,0.08)";
    });
});
