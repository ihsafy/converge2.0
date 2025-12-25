/**
 * CONVERGE - Auth Form Validation
 * Frontend only (no backend impact)
 */

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    if (!form) return;

    form.addEventListener("submit", (e) => {
        const inputs = form.querySelectorAll("input[required]");
        let valid = true;

        inputs.forEach(input => {
            if (input.value.trim() === "") {
                input.style.border = "1px solid red";
                valid = false;
            } else {
                input.style.border = "1px solid #cbd5f5";
            }
        });

        if (!valid) {
            e.preventDefault();
            alert("Please fill all required fields.");
        }
    });
});
