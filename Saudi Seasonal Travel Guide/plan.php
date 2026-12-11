<?php
include("db.php");

$output_html = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"] ?? "";
    $email = $_POST["email"] ?? "";
    $season = $_POST["season"] ?? "";
    $duration = $_POST["duration"] ?? "";
    $companions = $_POST["companions"] ?? "";
    $destination = $_POST["destination"] ?? "";
    $interests = $_POST["interests"] ?? [];

    $errors = [];

    $clean_name = is_string($full_name) ? trim($full_name) : "";
    if ($clean_name === "") {
        $errors[] = "Invalid full name";
    }

    $clean_email = is_string($email) ? trim($email) : "";
    if ($clean_email === "" || !filter_var($clean_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email";
    }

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
            "abha", "albaha", "taif", "jeddah",
            "yanbu", "tabuk"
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
        $clean_season = trim($season);
        $clean_duration = trim($duration);
        $clean_companions = trim($companions);
        $clean_destination = trim($destination);
        $clean_interests = array_map(function ($item) {
            return trim($item);
        }, $interests);

        $dest_name_map = [
            "riyadh"   => "Riyadh",
            "alula"    => "AlUla",
            "alahsa"   => "Al-Ahsa",
            "alkhobar" => "Al-Khobar",
            "abha"     => "Abha",
            "albaha"   => "Al-Baha",
            "taif"     => "Taif",
            "jeddah"   => "Jeddah",
            "yanbu"    => "Yanbu",
            "tabuk"    => "Tabuk"
        ];
        $dest_db_name = mysqli_real_escape_string($con, $dest_name_map[$clean_destination]);
        $dest_res = mysqli_query($con, "SELECT id FROM destination WHERE name = '$dest_db_name' LIMIT 1");

        if (!$dest_res || mysqli_num_rows($dest_res) === 0) {
            die("Destination not found in database.");
        }
        $destination_id = (int) mysqli_fetch_assoc($dest_res)["id"];

        $safe_name = mysqli_real_escape_string($con, $clean_name);
        $safe_email = mysqli_real_escape_string($con, $clean_email);

        $check_user = mysqli_query($con, "SELECT id FROM users WHERE email = '$safe_email' LIMIT 1");
        if ($check_user && mysqli_num_rows($check_user) > 0) {
            $user_id = (int) mysqli_fetch_assoc($check_user)["id"];
            mysqli_query($con, "UPDATE users SET full_name = '$safe_name' WHERE id = $user_id");
        } else {
            $insert_user = "INSERT INTO users (full_name, email) VALUES ('$safe_name', '$safe_email')";
            if (!mysqli_query($con, $insert_user)) {
                die("Database error saving user: " . mysqli_error($con));
            }
            $user_id = (int) mysqli_insert_id($con);
        }

        $duration_days_map = [
            "1-2" => 2,
            "3-4" => 4,
            "5+"  => 6
        ];
        $duration_days = $duration_days_map[$clean_duration];

        $travelers_map = [
            "solo"    => 1,
            "friends" => 2,
            "family"  => 4
        ];
        $travelers = $travelers_map[$clean_companions];

        $season_formatted = mysqli_real_escape_string($con, ucfirst($clean_season));
        $interests_label = !empty($clean_interests) ? implode(", ", $clean_interests) : "none";
        $notes_text = "Companions: $clean_companions | Duration range: $clean_duration | Interests: $interests_label";
        $safe_notes = mysqli_real_escape_string($con, $notes_text);

        $insert_plan = "INSERT INTO trip_plans (user_id, destination_id, season, duration_days, travelers, notes)
                        VALUES ($user_id, $destination_id, '$season_formatted', $duration_days, $travelers, '$safe_notes')";

        if (!mysqli_query($con, $insert_plan)) {
            die("Database error saving trip plan: " . mysqli_error($con));
        }

        ob_start();
        echo "<h2>Your Trip Plan</h2>";
        echo "Name: " . htmlspecialchars($clean_name, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Email: " . htmlspecialchars($clean_email, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Season: " . htmlspecialchars($clean_season, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Duration: " . htmlspecialchars($clean_duration, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Companions: " . htmlspecialchars($clean_companions, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Destination: " . htmlspecialchars($clean_destination, ENT_QUOTES, "UTF-8") . "<br>";

        echo "Interests:<br>";

        foreach ($clean_interests as $interest) {
            echo htmlspecialchars($interest, ENT_QUOTES, "UTF-8") . "<br>";
        }
        echo "<br><a href=\"plan.html\">Back to Plan Your Trip</a>";
        $output_html = ob_get_clean();

    } else {
        ob_start();
        echo "<h2>Please check your information:</h2>";

        foreach ($errors as $error) {
            echo htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "<br>";
        }
        echo "<br><a href=\"plan.html\">Back to Plan Your Trip</a>";
        $output_html = ob_get_clean();
    }

} else {
    $output_html = "Please submit the form first.<br><br><a href=\"plan.html\">Go to Plan Your Trip</a>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Your Trip Plan</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body class="content-page">
    <header>
        <h1>Saudi Seasonal Travel Guide</h1>
        <nav>
            <a href="HomePage.html">Home | </a>
            <a href="seasons.html">Explore The Cities | </a>
            <a href="experiences.html">Different Experiences | </a>
            <a href="compare.html">Compare Destinations | </a>
            <a href="plan.html">Plan Your Trip </a>
        </nav>
    </header>

    <div class="content-box">
        <?php echo $output_html; ?>
    </div>

    <footer>
        <a href="plan.html" class="prev-arrow">&larr; Back to Form</a>
        <a href="HomePage.html" class="next-arrow">Home &rarr;</a>
        <p style="clear: both;"></p>
    </footer>
</body>
</html>
