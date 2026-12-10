window.addEventListener("load", function () {
    var form = document.getElementById("tripForm");
    var resetBtn = document.getElementById("resetBtn");
    var travelersInput = document.getElementById("travelers");
    var durationSelect = document.getElementById("duration");
    var destinationSelect = document.getElementById("destination");

    if (!form) {
        return;
    }

    hideAllErrors();

    travelersInput.addEventListener("blur", function () {
        validateTravelers();
    });

    durationSelect.addEventListener("change", function () {
        validateDuration();
    });

    destinationSelect.addEventListener("change", function () {
        validateDestination();
    });

    if (resetBtn) {
        resetBtn.addEventListener("click", function () {
            hideAllErrors();
            var feedback = document.getElementById("form-feedback");
            feedback.style.visibility = "hidden";
            feedback.textContent = "";
        });
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        var isSeasonValid = validateSeason();
        var isInterestsValid = validateInterests();
        var isDurationValid = validateDuration();
        var isTravelersValid = validateTravelers();
        var isCompanionsValid = validateCompanions();
        var isDestinationValid = validateDestination();

        var feedback = document.getElementById("form-feedback");

        if (
            isSeasonValid &&
            isInterestsValid &&
            isDurationValid &&
            isTravelersValid &&
            isCompanionsValid &&
            isDestinationValid
        ) {
            var selectedSeason = getCheckedRadioValue(document.forms["tripForm"].season);
            var selectedCompanions = getCheckedRadioValue(document.forms["tripForm"].companions);
            var selectedInterests = getCheckedValues(document.forms["tripForm"].interests);
            var travelerCount = parseInt(travelersInput.value, 10);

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
                selectedInterests.join(", ");
        } else {
            feedback.style.visibility = "visible";
            feedback.style.color = "#b30000";
            feedback.style.backgroundColor = "#fff0f0";
            feedback.style.borderColor = "#cc0000";
            feedback.textContent = "Please fix the highlighted fields before submitting your trip plan.";
        }
    });

    function hideAllErrors() {
        var errors = document.getElementsByClassName("error");
        for (var i = 0; i < errors.length; i++) {
            errors[i].style.visibility = "hidden";
            errors[i].style.color = "red";
            errors[i].style.fontStyle = "italic";
        }
        travelersInput.style.borderColor = "";
        travelersInput.style.backgroundColor = "";
        durationSelect.style.borderColor = "";
        durationSelect.style.backgroundColor = "";
        destinationSelect.style.borderColor = "";
        destinationSelect.style.backgroundColor = "";
    }

    function showError(errorId, inputElement, message) {
        var errSpan = document.getElementById(errorId);
        if (message !== "") {
            errSpan.textContent = message;
        }
        errSpan.style.visibility = "visible";
        errSpan.style.color = "red";
        errSpan.style.fontStyle = "italic";

        if (inputElement) {
            inputElement.style.borderColor = "red";
            inputElement.style.backgroundColor = "#fff5f5";
        }
    }

    function clearError(errorId, inputElement) {
        var errSpan = document.getElementById(errorId);
        errSpan.style.visibility = "hidden";

        if (inputElement) {
            inputElement.style.borderColor = "";
            inputElement.style.backgroundColor = "";
        }
    }

    function getCheckedRadioValue(radioGroup) {
        for (var i = 0; i < radioGroup.length; i++) {
            if (radioGroup[i].checked) {
                return radioGroup[i].value;
            }
        }
        return "";
    }

    function getCheckedValues(checkboxGroup) {
        var selected = [];
        for (var i = 0; i < checkboxGroup.length; i++) {
            if (checkboxGroup[i].checked) {
                selected.push(checkboxGroup[i].value);
            }
        }
        return selected;
    }

    function validateSeason() {
        var val = getCheckedRadioValue(document.forms["tripForm"].season);
        if (val === "") {
            showError("seasonError", null, "Please select a season.");
            return false;
        }
        clearError("seasonError", null);
        return true;
    }

    function validateInterests() {
        var selected = getCheckedValues(document.forms["tripForm"].interests);
        if (selected.length === 0) {
            showError("interestsError", null, "Please select at least one interest.");
            return false;
        }
        clearError("interestsError", null);
        return true;
    }

    function validateDuration() {
        if (durationSelect.value === "") {
            showError("durationError", durationSelect, "Please choose a trip length.");
            return false;
        }
        clearError("durationError", durationSelect);
        return true;
    }

    function validateTravelers() {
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
        if (val === "") {
            showError("companionsError", null, "Please select who you are traveling with.");
            return false;
        }
        clearError("companionsError", null);
        return true;
    }

    function validateDestination() {
        if (destinationSelect.value === "") {
            showError("destinationError", destinationSelect, "Please choose a preferred destination.");
            return false;
        }
        clearError("destinationError", destinationSelect);
        return true;
    }
});
