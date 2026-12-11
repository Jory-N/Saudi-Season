window.addEventListener("load", function () {
    var form = document.getElementById("tripForm");
    var resetBtn = document.getElementById("resetBtn");
    var nameInput = form ? form.elements.full_name : null;
    var emailInput = form ? form.elements.email : null;
    var travelersInput = document.getElementById("travelers");
    var durationSelect = document.getElementById("duration");
    var destinationSelect = document.getElementById("destination");
    var feedback = document.getElementById("form-feedback");

    if (!form) {
        return;
    }

    hideAllErrors();

    if (nameInput) {
        nameInput.addEventListener("blur", function () {
            validateName();
        });
    }

    if (emailInput) {
        emailInput.addEventListener("blur", function () {
            validateEmail();
        });
    }

    if (travelersInput) {
        travelersInput.addEventListener("blur", function () {
            validateTravelers();
        });
    }

    if (durationSelect) {
        durationSelect.addEventListener("change", function () {
            validateDuration();
        });
    }

    if (destinationSelect) {
        destinationSelect.addEventListener("change", function () {
            validateDestination();
        });
    }

    form.addEventListener("input", function (event) {
        event.target.removeAttribute("aria-invalid");
    });

    form.addEventListener("change", function (event) {
        event.target.removeAttribute("aria-invalid");
    });

    form.addEventListener("reset", function () {
        hideAllErrors();
        if (feedback) {
            feedback.style.visibility = "hidden";
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener("click", function () {
            hideAllErrors();
            if (feedback) {
                feedback.style.visibility = "hidden";
                feedback.textContent = "";
                feedback.className = "form-feedback";
            }
        });
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        var firstInvalid = null;

        var isNameValid = validateName();
        if (!isNameValid && !firstInvalid && nameInput) {
            firstInvalid = nameInput;
        }

        var isEmailValid = validateEmail();
        if (!isEmailValid && !firstInvalid && emailInput) {
            firstInvalid = emailInput;
        }

        var isSeasonValid = validateSeason();
        if (!isSeasonValid && !firstInvalid && form.elements.season) {
            firstInvalid = form.elements.season[0] || form.elements.season;
        }

        var isInterestsValid = validateInterests();
        if (!isInterestsValid && !firstInvalid) {
            firstInvalid = form.querySelector('input[name="interests[]"]');
        }

        var isDurationValid = validateDuration();
        if (!isDurationValid && !firstInvalid && durationSelect) {
            firstInvalid = durationSelect;
        }

        var isTravelersValid = validateTravelers();
        if (!isTravelersValid && !firstInvalid && travelersInput) {
            firstInvalid = travelersInput;
        }

        var isCompanionsValid = validateCompanions();
        if (!isCompanionsValid && !firstInvalid && form.elements.companions) {
            firstInvalid = form.elements.companions[0] || form.elements.companions;
        }

        var isDestinationValid = validateDestination();
        if (!isDestinationValid && !firstInvalid && destinationSelect) {
            firstInvalid = destinationSelect;
        }

        if (
            isNameValid &&
            isEmailValid &&
            isSeasonValid &&
            isInterestsValid &&
            isDurationValid &&
            isTravelersValid &&
            isCompanionsValid &&
            isDestinationValid
        ) {
           /* var selectedSeason = getCheckedRadioValue(document.forms["tripForm"].season);
            var selectedCompanions = getCheckedRadioValue(document.forms["tripForm"].companions);
            var selectedInterests = getCheckedValues(document.forms["tripForm"].interests);
            var travelerCount = parseInt(travelersInput.value, 10);
            var suggestedTip = getTripSuggestion(destinationSelect.value, selectedSeason, selectedCompanions);

            feedback.style.visibility = "visible";
            feedback.style.color = "#1f5c2e";
            feedback.style.backgroundColor = "#eaf7ee";
            feedback.style.borderColor = "#2e8b57";
            feedback.innerHTML =
                "<strong>Trip Plan Ready!</strong> Season: " +
                selectedSeason +
                " | Destination: " +
                destinationSelect.value +
                " | Duration: " +
                durationSelect.value +
                " | Travelers: " +
                travelerCount +
                " (" +
                selectedCompanions +
                ") | Interests: " +
                selectedInterests.join(", ")+
                "<br><strong>Suggested Tip:</strong> " +
                suggestedTip;*/
            if (feedback) {
                feedback.style.visibility = "visible";
                feedback.style.color = "";
                feedback.style.backgroundColor = "";
                feedback.style.borderColor = "";
                feedback.className = "form-feedback";
                feedback.textContent = "Saving your trip...";
            }
            document.tripForm.submit();
        } else {
            if (feedback) {
                feedback.style.visibility = "visible";
                feedback.style.color = "#b30000";
                feedback.style.backgroundColor = "#fff0f0";
                feedback.style.borderColor = "#cc0000";
                feedback.className = "form-feedback error-message";
                feedback.textContent = "Please fix the highlighted fields before submitting your trip plan.";
            }
            if (firstInvalid && typeof firstInvalid.focus === "function") {
                firstInvalid.focus();
            }
        }
    });

    function getTripSuggestion(dest, season, companions) {
        var tip = "";

        if (dest === "riyadh") {
            tip = "Explore Diriyah, historic souqs, and modern city districts.";
        } else if (dest === "alula") {
            tip = "Plan desert stargazing and heritage site visits during cooler hours.";
        } else if (dest === "alahsa") {
            tip = "Visit the palm oasis, Al-Qarah mountain, and local traditional markets.";
        } else if (dest === "alkhobar") {
            tip = "Enjoy waterfront walks along the Corniche and coastal dining.";
        } else if (dest === "abha") {
            tip = "Pack a light jacket for highland breezes, mountain viewpoints, and green valleys.";
        } else if (dest === "albaha") {
            tip = "Focus on misty mountain trails, forests, and traditional stone villages.";
        } else if (dest === "taif") {
            tip = "Look for cool mountain weather, rose farms, and scenic ridge views.";
        } else if (dest === "jeddah") {
            tip = "Spend time around Al-Balad and the Red Sea waterfront in the evening.";
        } else {
            tip = "Balance outdoor sights with comfortable daytime pacing.";
        }

        if (season === "summer") {
            tip = tip + " Schedule outdoor stops early in the morning or after sunset.";
        } else if (season === "winter") {
            tip = tip + " Ideal season for desert and outdoor excursions across the kingdom.";
        }

        if (companions === "family") {
            tip = tip + " Group nearby stops together for easier family travel.";
        } else if (companions === "friends") {
            tip = tip + " Mix shared activities with flexible free time for group preferences.";
        }

        return tip;
    }

    function hideAllErrors() {
        var errors = document.getElementsByClassName("error");
        for (var i = 0; i < errors.length; i++) {
            errors[i].style.visibility = "hidden";
            errors[i].style.color = "red";
            errors[i].style.fontStyle = "italic";
        }

        var errorIds = [
            "nameError",
            "emailError",
            "seasonError",
            "interestsError",
            "durationError",
            "travelersError",
            "companionsError",
            "destinationError"
        ];
        for (var j = 0; j < errorIds.length; j++) {
            var errEl = document.getElementById(errorIds[j]);
            if (errEl) {
                errEl.style.visibility = "hidden";
                errEl.textContent = "";
            }
        }

        var invalidFields = form.querySelectorAll('[aria-invalid="true"]');
        for (var k = 0; k < invalidFields.length; k++) {
            invalidFields[k].removeAttribute("aria-invalid");
        }

        var styledFields = [nameInput, emailInput, travelersInput, durationSelect, destinationSelect];
        for (var m = 0; m < styledFields.length; m++) {
            if (styledFields[m]) {
                styledFields[m].style.borderColor = "";
                styledFields[m].style.backgroundColor = "";
            }
        }
    }

    function showError(errorId, inputElement, message) {
        var errSpan = document.getElementById(errorId);
        if (errSpan) {
            if (message !== "") {
                errSpan.textContent = message;
            }
            errSpan.style.visibility = "visible";
            errSpan.style.color = "red";
            errSpan.style.fontStyle = "italic";
        }

        if (inputElement) {
            inputElement.setAttribute("aria-invalid", "true");
            inputElement.style.borderColor = "red";
            inputElement.style.backgroundColor = "#fff5f5";
        }
    }

    function clearError(errorId, inputElement) {
        var errSpan = document.getElementById(errorId);
        if (errSpan) {
            errSpan.style.visibility = "hidden";
            errSpan.textContent = "";
        }

        if (inputElement) {
            inputElement.removeAttribute("aria-invalid");
            inputElement.style.borderColor = "";
            inputElement.style.backgroundColor = "";
        }
    }

    function getCheckedRadioValue(radioGroup) {
        if (!radioGroup) {
            return "";
        }
        if (typeof radioGroup.value === "string" && radioGroup.value !== "") {
            return radioGroup.value;
        }
        for (var i = 0; i < radioGroup.length; i++) {
            if (radioGroup[i].checked) {
                return radioGroup[i].value;
            }
        }
        return "";
    }

    function getCheckedValues(checkboxGroup) {
        var selected = [];
        if (!checkboxGroup) {
            return selected;
        }
        for (var i = 0; i < checkboxGroup.length; i++) {
            if (checkboxGroup[i].checked) {
                selected.push(checkboxGroup[i].value);
            }
        }
        return selected;
    }

    function validateName() {
        if (!nameInput) {
            return true;
        }
        var nameValue = nameInput.value.trim();
        var namePattern = /^[\p{L}\p{M}][\p{L}\p{M} .'-]{1,79}$/u;
        if (!namePattern.test(nameValue)) {
            showError("nameError", nameInput, "Enter a valid name using at least 2 letters.");
            return false;
        }
        clearError("nameError", nameInput);
        return true;
    }

    function validateEmail() {
        if (!emailInput) {
            return true;
        }
        if (!emailInput.value.trim() || !emailInput.validity.valid) {
            showError("emailError", emailInput, "Enter a valid email address.");
            return false;
        }
        clearError("emailError", emailInput);
        return true;
    }

    function validateSeason() {
        var val = getCheckedRadioValue(document.forms["tripForm"].season);
        var firstSeason = form.elements.season ? (form.elements.season[0] || form.elements.season) : null;
        if (!["winter", "spring", "summer", "autumn"].includes(val)) {
            showError("seasonError", firstSeason, "Please select a season.");
            return false;
        }
        clearError("seasonError", firstSeason);
        return true;
    }

    function validateInterests() {
        var selected = getCheckedValues(document.forms["tripForm"]["interests[]"]);
        var firstInterest = form.querySelector('input[name="interests[]"]');
        if (selected.length === 0) {
            showError("interestsError", firstInterest, "Please select at least one interest.");
            return false;
        }
        clearError("interestsError", firstInterest);
        return true;
    }

    function validateDuration() {
        if (!durationSelect) {
            return true;
        }
        if (!["1-2", "3-4", "5+"].includes(durationSelect.value)) {
            showError("durationError", durationSelect, "Please choose a trip length.");
            return false;
        }
        clearError("durationError", durationSelect);
        return true;
    }

    function validateTravelers() {
        if (!travelersInput) {
            return true;
        }
        var rawValue = travelersInput.value;

        if (rawValue === "" || rawValue === " ") {
            showError("travelersError", travelersInput, "Please enter the number of travelers.");
            return false;
        }

        var num = parseInt(rawValue, 10);
        if (num !== num) {
            showError("travelersError", travelersInput, "Travelers must be a valid number.");
            return false;
        }

        if (num < 1 || num > 20) {
            showError("travelersError", travelersInput, "Travelers must be between 1 and 20.");
            return false;
        }

        clearError("travelersError", travelersInput);
        return true;
    }

    function validateCompanions() {
        var val = getCheckedRadioValue(document.forms["tripForm"].companions);
        var firstCompanion = form.elements.companions ? (form.elements.companions[0] || form.elements.companions) : null;
        if (!["solo", "friends", "family"].includes(val)) {
            showError("companionsError", firstCompanion, "Please select who you are traveling with.");
            return false;
        }
        clearError("companionsError", firstCompanion);
        return true;
    }

    function validateDestination() {
        if (!destinationSelect) {
            return true;
        }
        var validDestinations = [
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
        ];
        if (!validDestinations.includes(destinationSelect.value)) {
            showError("destinationError", destinationSelect, "Please choose a preferred destination.");
            return false;
        }
        clearError("destinationError", destinationSelect);
        return true;
    }
});
