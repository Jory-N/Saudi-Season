
function showSeasonTip(season) {

    var tip = document.getElementById("seasonTip");

    if (season == "Winter") {
        tip.textContent =
            "Recommended: AlUla, Riyadh and Al-Ahsa. Ideal for heritage tours, desert adventures and cultural experiences.";
    }
    else if (season == "Spring") {
        tip.textContent =
            "Recommended: Taif and Al-Baha. Ideal for rose gardens, mountain views and nature walks.";
    }
    else if (season == "Summer") {
        tip.textContent =
            "Recommended: Abha and Al-Baha. Ideal for mountain trips, hiking and escaping the summer heat.";
    }
    else if (season == "Autumn") {
        tip.textContent =
            "Recommended: Jeddah and Yanbu. Ideal for coastal walks, beaches and outdoor activities.";
    }

    tip.style.color = "#5c4799";
}

function resetSeasonTip() {

    var tip = document.getElementById("seasonTip");

    tip.textContent =
        "Move your mouse over a season to discover recommended destinations.";

    tip.style.color = "#333333";
}

function toggleTravelTips() {

    var tips = document.getElementById("extraTips");
    var button = document.getElementById("tipsButton");

    if (tips.style.display == "none") {
        tips.style.display = "block";
        button.textContent = "Hide Travel Checklist";
    }
    else {
        tips.style.display = "none";
        button.textContent = "Show Travel Checklist";
    }
}
