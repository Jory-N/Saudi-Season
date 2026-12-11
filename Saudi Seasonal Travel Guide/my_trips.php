<?php
include("db.php");

$email_input = "";
$trips = [];
$error_msg = "";
$searched = false;

if (isset($_GET["email"])) {
    $searched = true;
    $email_input = trim($_GET["email"]);

    if ($email_input == "" || !filter_var($email_input, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        $safe_email = mysqli_real_escape_string($con, $email_input);

        $sql = "SELECT tp.id,
                       u.full_name,
                       u.email,
                       d.name AS destination_name,
                       d.region,
                       tp.season,
                       tp.duration_days,
                       tp.travelers,
                       tp.notes,
                       tp.created_at
                FROM trip_plans tp
                INNER JOIN users u ON tp.user_id = u.id
                INNER JOIN destination d ON tp.destination_id = d.id
                WHERE u.email = '$safe_email'
                ORDER BY tp.created_at DESC, tp.id DESC";

        $result = mysqli_query($con, $sql);

        if (!$result) {
            $error_msg = "Database query error: " . mysqli_error($con);
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $trips[] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Trips</title>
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
            <a href="plan.html">Plan Your Trip | </a>
            <a href="my_trips.html">My Trips </a>
        </nav>
    </header>

    <div class="content-box">
        <h2>My Trips</h2>

        <?php
        if (!$searched || $error_msg != "") {
            if ($error_msg != "") {
                echo "<p><strong>" . htmlspecialchars($error_msg) . "</strong></p>";
            }
            echo '<p><a href="my_trips.html">&larr; Enter Email Address</a></p>';

        } elseif (count($trips) == 0) {
            echo "<p>No saved trips were found for <strong>" . htmlspecialchars($email_input) . "</strong>.</p>";
            echo '<p><a href="my_trips.html">Try Another Email</a> | <a href="plan.html">Plan a New Trip</a></p>';

        } else {
            echo "<h3>Saved Trips for " . htmlspecialchars($trips[0]["full_name"]) . " (" . htmlspecialchars($trips[0]["email"]) . ")</h3>";

            foreach ($trips as $trip) {
                echo '<div style="border: 1px solid #d8d0ec; padding: 12px; margin-bottom: 14px; border-radius: 6px;">';
                echo "<p><strong>Destination:</strong> " . htmlspecialchars($trip["destination_name"]) . " (" . htmlspecialchars($trip["region"]) . ")</p>";
                echo "<p><strong>Season:</strong> " . htmlspecialchars($trip["season"]) . "</p>";
                echo "<p><strong>Duration:</strong> " . htmlspecialchars($trip["duration_days"]) . " days</p>";
                echo "<p><strong>Travelers:</strong> " . htmlspecialchars($trip["travelers"]) . "</p>";

                if ($trip["notes"] != "") {
                    echo "<p><strong>Details:</strong> " . htmlspecialchars($trip["notes"]) . "</p>";
                }

                echo "<p><small>Saved on: " . htmlspecialchars($trip["created_at"]) . "</small></p>";
                echo "</div>";
            }

            echo '<p><a href="my_trips.html">&larr; Search Another Email</a> | <a href="plan.html">Plan Another Trip</a></p>';
        }
        ?>
    </div>

    <footer>
        <a href="my_trips.html" class="prev-arrow">&larr; Lookup Email</a>
        <a href="HomePage.html" class="next-arrow">Home &rarr;</a>
        <p style="clear: both;"></p>
    </footer>
</body>
</html>
