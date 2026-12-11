
function showSeasonTip(season) {

    var tip = document.getElementById("seasonTip");

    if (season == "Winter") {
        tip.textContent =
            "Winter: Enjoy desert adventures and heritage sites.";
    }
    else if (season == "Spring") {
        tip.textContent =
            "Spring: Explore gardens, valleys and blooming roses.";
    }
    else if (season == "Summer") {
        tip.textContent =
            "Summer: Visit cooler mountain destinations.";
    }
    else if (season == "Autumn") {
        tip.textContent =
            "Autumn: Enjoy coastal destinations and outdoor activities.";
    }

    tip.style.color = "#5c4799";
}

// Mouseout event
function resetSeasonTip() {

    var tip = document.getElementById("seasonTip");

    tip.textContent =
        "Move your mouse over a season to discover a travel tip.";

    tip.style.color = "#333333";
}

// Click event
function toggleTravelTips() {

    var tips = document.getElementById("extraTips");
    var button = document.getElementById("tipsButton");

    if (tips.style.display == "none") {

        tips.style.display = "block";
        button.textContent = "Hide Travel Tips";

    }
    else {

        tips.style.display = "none";
        button.textContent = "Show More Travel Tips";

    }
}
