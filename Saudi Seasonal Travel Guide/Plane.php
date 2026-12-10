<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $season = $_POST["season"] ?? "";
    $duration = $_POST["duration"] ?? "";
    $companions = $_POST["companions"] ?? "";
    $destination = $_POST["destination"] ?? "";
    $interests = $_POST["interests"] ?? [];

    $errors = [];

    if (!is_string($season) ||
        !in_array(trim($season), ["winter", "spring", "summer", "autumn"], true)) {
        $errors[] = "Invalid season";
    }

    if (!is_string($duration) ||
        !in_array(trim($duration), ["1-2", "3-4", "5+"], true)) {
        $errors[] = "Invalid duration";
    }

    if (!is_string($companions) ||
        !in_array(trim($companions), ["solo", "friends", "family"], true)) {
        $errors[] = "Invalid companions";
    }

    if (!is_string($destination) ||
        !in_array(trim($destination), [
            "riyadh", "alula", "alahsa", "alkhobar",
            "abha", "albaha", "taif", "jeddah"
        ], true)) {
        $errors[] = "Invalid destination";
    }

    if (!is_array($interests)) {
        $errors[] = "Invalid interests";
    } else {
        foreach ($interests as $interest) {
            if (!is_string($interest) ||
                !in_array(trim($interest), [
                    "nature", "heritage", "adventure", "beaches", "city"
                ], true)) {
                $errors[] = "Invalid interest";
                break;
            }
        }
    }

    if (empty($errors)) {
        echo "<h2>Your Trip Plan</h2>";
        echo "Season: " . htmlspecialchars(trim($season), ENT_QUOTES, "UTF-8") . "<br>";
        echo "Duration: " . htmlspecialchars(trim($duration), ENT_QUOTES, "UTF-8") . "<br>";
        echo "Companions: " . htmlspecialchars(trim($companions), ENT_QUOTES, "UTF-8") . "<br>";
        echo "Destination: " . htmlspecialchars(trim($destination), ENT_QUOTES, "UTF-8") . "<br>";

        echo "Interests:<br>";

        foreach ($interests as $interest) {
            echo htmlspecialchars(trim($interest), ENT_QUOTES, "UTF-8") . "<br>";
        }

    } else {

        echo "<h2>Please check your information:</h2>";

        foreach ($errors as $error) {
            echo htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "<br>";
        }
    }

} else {
    echo "Please submit the form first.";
}

?>
