
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("tripForm");
    const dateInput = document.getElementById("travelDate");
    const feedback = document.getElementById("form-feedback");

    if (!form) return;

    const today = new Date();

    const localToday = new Date(
        today.getTime() - today.getTimezoneOffset() * 60000
    ).toISOString().slice(0, 10);

    dateInput.min = localToday;

    function showError(field, message) {

        field.setAttribute("aria-invalid", "true");

        const error = document.createElement("p");
        error.className = "field-error";
        error.textContent = message;

        const label = field.closest("label");

        if (label) {
            label.appendChild(error);
        }
    }

    function clearErrors() {

        form.querySelectorAll(".field-error").forEach(function (error) {
            error.remove();
        });

        form.querySelectorAll('[aria-invalid="true"]').forEach(function (field) {
            field.removeAttribute("aria-invalid");
        });

        feedback.textContent = "";
        feedback.className = "form-feedback";
    }

    function check(field, condition, message) {

        if (!condition) {
            showError(field, message);
            return false;
        }

        return true;
    }

    function validateForm() {

        clearErrors();

        let valid = true;
        let firstInvalid = null;

        function validate(field, condition, message) {

            if (!check(field, condition, message)) {
                valid = false;

                if (!firstInvalid) {
                    firstInvalid = field;
                }
            }
        }

        const name = form.elements.full_name;
        const email = form.elements.email;
        const companions = form.elements.companions;
        const travelers = form.elements.travelers;
        const destination = form.elements.destination;
        const days = form.elements.days;
        const pace = form.elements.pace;
        const budget = form.elements.budget;

        const nameValue = name.value.trim();
        const namePattern = /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,79}$/u;

        validate(
            name,
            nameValue.length >= 2 &&
            nameValue.length <= 80 &&
            namePattern.test(nameValue),
            "Please enter a valid name using letters only."
        );

        validate(
            email,
            email.value.trim() !== "" &&
            email.validity.valid,
            "Please enter a valid email address."
        );

        validate(
            companions,
            ["solo", "friends", "family", "couple"].includes(companions.value),
            "Please select who you are travelling with."
        );

        const travelerCount = travelers.valueAsNumber;

        validate(
            travelers,
            travelers.value !== "" &&
            Number.isInteger(travelerCount) &&
            travelerCount >= 1 &&
            travelerCount <= 20,
            "Enter a whole number between 1 and 20."
        );

        validate(
            destination,
            [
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
            ].includes(destination.value),
            "Please select a destination."
        );

        validate(
            dateInput,
            dateInput.value !== "" &&
            dateInput.value >= localToday &&
            dateInput.validity.valid,
            "Please choose today or a future arrival date."
        );

        const dayCount = days.valueAsNumber;

        validate(
            days,
            days.value !== "" &&
            Number.isInteger(dayCount) &&
            dayCount >= 1 &&
            dayCount <= 7,
            "Enter a whole number between 1 and 7."
        );

        validate(
            pace,
            ["balanced", "relaxed", "active"].includes(pace.value),
            "Please select a daily pace."
        );

        const interests = form.querySelectorAll(
            'input[name="interests[]"]:checked'
        );

        if (interests.length === 0) {

            const error = document.createElement("p");
            error.className = "field-error";
            error.textContent = "Please select at least one interest.";

            form.querySelector(".interest-grid").appendChild(error);

            valid = false;

            if (!firstInvalid) {
                firstInvalid = form.querySelector(
                    'input[name="interests[]"]'
                );
            }
        }

        validate(
            budget,
            ["flexible", "low", "medium", "high"].includes(budget.value),
            "Please select a budget."
        );

        if (!valid) {

            feedback.textContent = "Please correct the highlighted fields.";
            feedback.className = "form-feedback error-message";

            if (firstInvalid) {
                firstInvalid.focus();
            }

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

    function clearFieldError(field) {

        const label = field.closest("label");

        if (label) {

            const error = label.querySelector(".field-error");

            if (error) {
                error.remove();
                field.removeAttribute("aria-invalid");
            }
        }

        if (field.name === "interests[]") {

            const error = form.querySelector(
                ".interest-grid .field-error"
            );

            const selected = form.querySelector(
                'input[name="interests[]"]:checked'
            );

            if (error && selected) {
                error.remove();
            }
        }
    }

    form.addEventListener("input", function (event) {

        if (event.target.matches("input, select")) {
            clearFieldError(event.target);
        }

    });

    form.addEventListener("change", function (event) {

        if (event.target.matches("input, select")) {
            clearFieldError(event.target);
        }

    });

    form.addEventListener("reset", function () {

        clearErrors();

    });

});
