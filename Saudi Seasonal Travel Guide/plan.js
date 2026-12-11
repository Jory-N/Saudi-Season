```javascript
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("tripForm");
    const feedback = document.getElementById("form-feedback");

    if (!form) return;

    const errorIds = [
        "nameError",
        "emailError",
        "seasonError",
        "interestsError",
        "durationError",
        "companionsError",
        "destinationError"
    ];

    function clearErrors() {
        errorIds.forEach(function (id) {
            document.getElementById(id).textContent = "";
        });

        form.querySelectorAll('[aria-invalid="true"]').forEach(function (field) {
            field.removeAttribute("aria-invalid");
        });

        feedback.textContent = "";
        feedback.className = "form-feedback";
    }

    function showError(field, errorId, message) {
        document.getElementById(errorId).textContent = message;
        field.setAttribute("aria-invalid", "true");
    }

    function validateForm() {

        clearErrors();

        let valid = true;
        let firstInvalid = null;

        function fail(field, errorId, message) {
            showError(field, errorId, message);
            valid = false;

            if (!firstInvalid) {
                firstInvalid = field;
            }
        }

        const name = form.elements.full_name;
        const email = form.elements.email;
        const season = form.elements.season;
        const duration = form.elements.duration;
        const companions = form.elements.companions;
        const destination = form.elements.destination;

        const nameValue = name.value.trim();
        const namePattern = /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,79}$/u;

        if (!namePattern.test(nameValue)) {
            fail(name, "nameError", "Enter a valid name using at least 2 letters.");
        }

        if (!email.value.trim() || !email.validity.valid) {
            fail(email, "emailError", "Enter a valid email address.");
        }

        if (!["winter", "spring", "summer", "autumn"].includes(season.value)) {
            fail(season[0], "seasonError", "Please select a season.");
        }

        const interests = form.querySelectorAll(
            'input[name="interests[]"]:checked'
        );

        if (interests.length === 0) {
            fail(
                form.querySelector('input[name="interests[]"]'),
                "interestsError",
                "Please select at least one interest."
            );
        }

        if (!["1-2", "3-4", "5+"].includes(duration.value)) {
            fail(duration, "durationError", "Please select your trip length.");
        }

        if (!["solo", "friends", "family"].includes(companions.value)) {
            fail(companions[0], "companionsError", "Please select who you are travelling with.");
        }

        if (![
            "riyadh",
            "alula",
            "alahsa",
            "alkhobar",
            "abha",
            "albaha",
            "taif",
            "jeddah",
            "yanbu",
            "tabuk"
        ].includes(destination.value)) {
            fail(destination, "destinationError", "Please select a destination.");
        }

        if (!valid) {
            feedback.textContent = "Please correct the highlighted fields.";
            feedback.className = "form-feedback error-message";
            firstInvalid.focus();
            return false;
        }

        feedback.textContent = "Generating your itinerary...";
        feedback.className = "form-feedback";

        return true;
    }

    form.addEventListener("submit", function (event) {
        if (!validateForm()) {
            event.preventDefault();
        }
    });

    form.addEventListener("input", function (event) {
        event.target.removeAttribute("aria-invalid");
    });

    form.addEventListener("change", function (event) {
        event.target.removeAttribute("aria-invalid");
    });

    form.addEventListener("reset", function () {
        clearErrors();
    });

});
```
