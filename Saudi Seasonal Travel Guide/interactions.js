
function updateActivityCount() {

    var list = document.getElementById("bucketList");

    document.getElementById("activityCount").textContent =
        list.children.length + " activities selected";
}

function addActivity(button) {

    var list = document.getElementById("bucketList");
    var item = document.createElement("li");

    item.textContent = button.parentNode.firstChild.textContent;

    var remove = document.createElement("button");

    remove.textContent = "Remove";
    remove.type = "button";

    remove.onclick = function() {

        list.removeChild(item);
        button.disabled = false;
        updateActivityCount();
    };

    item.appendChild(remove);
    list.appendChild(item);

    button.disabled = true;

    updateActivityCount();
}

function clearActivities() {

    var list = document.getElementById("bucketList");

    while (list.children.length > 0) {
        list.removeChild(list.children[0]);
    }

    var sections = document.getElementsByClassName("experience");

    for (var i = 0; i < sections.length; i++) {

        var buttons = sections[i].getElementsByTagName("button");

        for (var j = 0; j < buttons.length; j++) {
            buttons[j].disabled = false;
        }
    }

    updateActivityCount();
}

function filterExperiences(selected) {

    var sections = document.getElementsByClassName("experience");

    for (var i = 0; i < sections.length; i++) {

        if (selected == "All" || sections[i].id == selected) {
            sections[i].style.display = "block";
        }
        else {
            sections[i].style.display = "none";
        }
    }
}

var cityData = {

    "Riyadh": ["Central", "Winter", "City/Heritage", "3 days"],

    "AlUla": ["Northern", "Winter", "Heritage/Nature", "3–4 days"],

    "Al-Ahsa": ["Eastern", "Winter", "Heritage/Nature", "2 days"],

    "Al-Khobar": ["Eastern", "Autumn/Winter", "Sea/City", "2 days"],

    "Abha": ["Southern", "Summer", "Nature", "2–3 days"],

    "Al-Baha": ["Southern", "Spring/Summer", "Nature", "2–3 days"],

    "Taif": ["Western", "Spring", "Nature/Culture", "2 days"],

    "Jeddah": ["Western", "Autumn/Winter", "Sea/Culture", "2–3 days"],

    "Yanbu": ["Western", "Autumn/Winter", "Sea/Culture", "2–3 days"],

    "Tabuk": ["Northwestern", "Winter", "Nature/Adventure", "3 days"]
};

function compareCities() {

    var first = document.getElementById("city1").value;
    var second = document.getElementById("city2").value;
    var result = document.getElementById("comparisonResult");

    if (first == second) {
        result.textContent = "Please select two different destinations.";
        return;
    }

    if (!cityData[first] || !cityData[second]) {
        result.textContent = "Destination information is unavailable.";
        return;
    }

    var criteria = ["Region", "Best Season", "Experience", "Suggested Trip Length"];

    var table = "<table><tr><th>Criteria</th><th>" +
        first + "</th><th>" + second + "</th></tr>";

    for (var i = 0; i < criteria.length; i++) {

        table += "<tr><td>" + criteria[i] +
            "</td><td>" + cityData[first][i] +
            "</td><td>" + cityData[second][i] +
            "</td></tr>";
    }

    var season = document.getElementById("travelSeason").value;

    var firstMatch = matchesSeason(cityData[first][1], season);
    var secondMatch = matchesSeason(cityData[second][1], season);

    var recommendation;

    if (firstMatch && secondMatch) {

        recommendation =
            "Both destinations are suitable for " + season +
            ". Choose based on your preferred activities and trip length.";
    }
    else if (firstMatch) {

        recommendation = first +
            " is more suitable for " + season + ".";
    }
    else if (secondMatch) {

        recommendation = second +
            " is more suitable for " + season + ".";
    }
    else {

        recommendation =
            "Neither destination is recommended for " +
            season + " in our guide. Consider another season or destination.";
    }

    result.innerHTML = table + "</table>" +
        "<p><strong>Recommendation:</strong> " +
        recommendation + "</p>" +
        "<p>Ready to choose? Continue to Plan Your Trip.</p>" +
        "<a href='plan.html' class='admin-button'>Plan Your Trip</a>";
}

function matchesSeason(best, season) {

    return best == season ||

        (best == "Autumn/Winter" &&
        (season == "Autumn" || season == "Winter")) ||

        (best == "Spring/Summer" &&
        (season == "Spring" || season == "Summer"));
}

function filterSeasons(selected) {

    var seasons = ["Winter", "Spring", "Summer", "Autumn"];

    var count = 0;

    for (var i = 0; i < seasons.length; i++) {

        var section = document.getElementById(seasons[i]);

        if (selected == "All" || selected == seasons[i]) {

            section.style.display = "block";

            count += section.getElementsByTagName("li").length;
        }
        else {
            section.style.display = "none";
        }
    }

    document.getElementById("seasonCount").textContent =
        count + " seasonal destination listings";
}

function initializeSeasons() {

    var selected = "All";

    var seasons = ["Winter", "Spring", "Summer", "Autumn"];

    for (var i = 0; i < seasons.length; i++) {

        if (window.location.hash == "#" + seasons[i]) {
            selected = seasons[i];
        }
    }

    document.getElementById("seasonFilter").value = selected;

    filterSeasons(selected);
}
