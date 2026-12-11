
<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once "db.php";
mysqli_set_charset($con, "utf8mb4");

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$errors = [];
$trip = null;
$activities = [];
$matchingActivities = [];
$noInterestMatch = false;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $errors[] = "Please submit the trip form first.";
} else {
    $fullName = $_POST["full_name"] ?? "";
    $email = $_POST["email"] ?? "";
    $season = $_POST["season"] ?? "";
    $duration = $_POST["duration"] ?? "";
    $companions = $_POST["companions"] ?? "";
    $destinationKey = $_POST["destination"] ?? "";
    $interests = $_POST["interests"] ?? [];

    $fullName = is_string($fullName) ? trim($fullName) : "";
    $email = is_string($email) ? trim($email) : "";

    $seasonNames = [
        "winter" => "Winter",
        "spring" => "Spring",
        "summer" => "Summer",
        "autumn" => "Autumn"
    ];

    $durationDays = [
        "1-2" => 2,
        "3-4" => 4,
        "5+" => 6
    ];

    $durationLabels = [
        "1-2" => "1–2 days",
        "3-4" => "3–4 days",
        "5+" => "5+ days"
    ];

    $companionLabels = [
        "solo" => "Solo",
        "friends" => "Friends",
        "family" => "Family"
    ];

    $travelerCounts = [
        "solo" => 1,
        "friends" => 2,
        "family" => 4
    ];

    $destinationNames = [
        "riyadh" => "Riyadh",
        "alula" => "AlUla",
        "alahsa" => "Al-Ahsa",
        "alkhobar" => "Al-Khobar",
        "abha" => "Abha",
        "albaha" => "Al-Baha",
        "taif" => "Taif",
        "jeddah" => "Jeddah",
        "yanbu" => "Yanbu",
        "tabuk" => "Tabuk"
    ];

    $interestLabels = [
        "nature" => "Nature",
        "heritage" => "Heritage & Culture",
        "adventure" => "Adventure",
        "beaches" => "Beaches",
        "city" => "City experiences"
    ];

    $nameLength = preg_match_all("/./us", $fullName, $nameMatches);

    if ($fullName === "" || $nameLength === false || $nameLength > 80) {
        $errors[] = "Enter a name that is no longer than 80 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $errors[] = "Enter a valid email address.";
    }

    if (!is_string($season) || !isset($seasonNames[$season])) {
        $errors[] = "Choose a valid travel season.";
    }

    if (!is_string($duration) || !isset($durationDays[$duration])) {
        $errors[] = "Choose a valid trip length.";
    }

    if (!is_string($companions) || !isset($companionLabels[$companions])) {
        $errors[] = "Choose who you are traveling with.";
    }

    if (!is_string($destinationKey) || !isset($destinationNames[$destinationKey])) {
        $errors[] = "Choose a valid destination.";
    }

    if (!is_array($interests)) {
        $errors[] = "Your selected interests are not valid.";
        $interests = [];
    } else {
        foreach ($interests as $interest) {
            if (!is_string($interest) || !isset($interestLabels[$interest])) {
                $errors[] = "One or more selected interests are not valid.";
                break;
            }
        }
    }

    if (empty($errors)) {
        $destinationName = $destinationNames[$destinationKey];
        $seasonName = $seasonNames[$season];
        $numberOfDays = $durationDays[$duration];
        $numberOfTravelers = $travelerCounts[$companions];

        $destinationStatement = mysqli_prepare(
            $con,
            "SELECT id, name, region, best_season, description FROM destination WHERE name = ? LIMIT 1"
        );

        if (!$destinationStatement) {
            $errors[] = "The destination could not be loaded. Please try again.";
        } else {
            mysqli_stmt_bind_param($destinationStatement, "s", $destinationName);
            mysqli_stmt_execute($destinationStatement);

            mysqli_stmt_bind_result(
                $destinationStatement,
                $destinationId,
                $savedDestinationName,
                $destinationRegion,
                $bestSeason,
                $destinationDescription
            );

            if (!mysqli_stmt_fetch($destinationStatement)) {
                $errors[] = "This destination could not be found in the database.";
            }

            mysqli_stmt_close($destinationStatement);
        }

        if (empty($errors)) {
            $userStatement = mysqli_prepare(
                $con,
                "SELECT id FROM users WHERE email = ? LIMIT 1"
            );

            if (!$userStatement) {
                $errors[] = "Your details could not be saved. Please try again.";
            } else {
                mysqli_stmt_bind_param($userStatement, "s", $email);
                mysqli_stmt_execute($userStatement);
                mysqli_stmt_bind_result($userStatement, $userId);

                $userFound = mysqli_stmt_fetch($userStatement);

                mysqli_stmt_close($userStatement);

                if ($userFound) {
                    $updateUserStatement = mysqli_prepare(
                        $con,
                        "UPDATE users SET full_name = ? WHERE id = ?"
                    );

                    if (!$updateUserStatement) {
                        $errors[] = "Your details could not be updated. Please try again.";
                    } else {
                        mysqli_stmt_bind_param(
                            $updateUserStatement,
                            "si",
                            $fullName,
                            $userId
                        );

                        if (!mysqli_stmt_execute($updateUserStatement)) {
                            $errors[] = "Your details could not be updated. Please try again.";
                        }

                        mysqli_stmt_close($updateUserStatement);
                    }
                } else {
                    $insertUserStatement = mysqli_prepare(
                        $con,
                        "INSERT INTO users (full_name, email) VALUES (?, ?)"
                    );

                    if (!$insertUserStatement) {
                        $errors[] = "Your details could not be saved. Please try again.";
                    } else {
                        mysqli_stmt_bind_param(
                            $insertUserStatement,
                            "ss",
                            $fullName,
                            $email
                        );

                        if (!mysqli_stmt_execute($insertUserStatement)) {
                            $errors[] = "Your details could not be saved. Please try again.";
                        } else {
                            $userId = mysqli_insert_id($con);
                        }

                        mysqli_stmt_close($insertUserStatement);
                    }
                }
            }
        }

        if (empty($errors)) {
            $selectedInterestNames = [];

            foreach ($interests as $interest) {
                $selectedInterestNames[] = $interest;
            }

            $interestText = empty($selectedInterestNames)
                ? "No interests selected"
                : implode(", ", $selectedInterestNames);

            $notes = "Companions: " . $companions .
                " | Duration range: " . $duration .
                " | Interests: " . $interestText;

            $insertTripStatement = mysqli_prepare(
                $con,
                "INSERT INTO trip_plans (user_id, destination_id, season, duration_days, travelers, notes) VALUES (?, ?, ?, ?, ?, ?)"
            );

            if (!$insertTripStatement) {
                $errors[] = "Your trip could not be saved. Please try again.";
            } else {
                mysqli_stmt_bind_param(
                    $insertTripStatement,
                    "iisiis",
                    $userId,
                    $destinationId,
                    $seasonName,
                    $numberOfDays,
                    $numberOfTravelers,
                    $notes
                );

                if (!mysqli_stmt_execute($insertTripStatement)) {
                    $errors[] = "Your trip could not be saved. Please try again.";
                }

                mysqli_stmt_close($insertTripStatement);
            }
        }

        if (empty($errors)) {
            $activityStatement = mysqli_prepare(
                $con,
                "SELECT id, name, description FROM activities WHERE destination_id = ? ORDER BY id"
            );

            if (!$activityStatement) {
                $errors[] = "The recommendations could not be loaded. Please try again.";
            } else {
                mysqli_stmt_bind_param(
                    $activityStatement,
                    "i",
                    $destinationId
                );

                mysqli_stmt_execute($activityStatement);

                mysqli_stmt_bind_result(
                    $activityStatement,
                    $activityId,
                    $activityName,
                    $activityDescription
                );

                while (mysqli_stmt_fetch($activityStatement)) {
                    $activities[] = [
                        "id" => $activityId,
                        "name" => $activityName,
                        "description" => $activityDescription
                    ];
                }

                mysqli_stmt_close($activityStatement);
            }
        }

        if (empty($errors)) {
            $interestKeywords = [
                "nature" => [
                    "nature", "mountain", "forest", "valley",
                    "oasis", "scenery", "landscape", "desert",
                    "rock", "green"
                ],
                "heritage" => [
                    "heritage", "historic", "historical",
                    "old town", "old streets", "hegra",
                    "diriyah", "souq", "traditional",
                    "coral-stone", "nabataean", "culture"
                ],
                "adventure" => [
                    "hike", "hiking", "trail", "trails",
                    "adventure", "outdoor", "climb", "desert"
                ],
                "beaches" => [
                    "beach", "beaches", "coast", "corniche",
                    "waterfront", "red sea", "gulf", "sea"
                ],
                "city" => [
                    "city", "modern", "cafe", "cafes",
                    "restaurant", "restaurants", "shopping",
                    "entertainment", "market", "souq"
                ]
            ];

            if (empty($interests)) {
                $matchingActivities = $activities;
            } else {
                foreach ($activities as $activity) {
                    $activityText = strtolower(
                        $activity["name"] . " " . $activity["description"]
                    );

                    $matchesInterest = false;

                    foreach ($interests as $interest) {
                        foreach ($interestKeywords[$interest] as $keyword) {
                            if (strpos($activityText, $keyword) !== false) {
                                $matchesInterest = true;
                                break 2;
                            }
                        }
                    }

                    if ($matchesInterest) {
                        $matchingActivities[] = $activity;
                    }
                }

                if (empty($matchingActivities) && !empty($activities)) {
                    $matchingActivities = $activities;
                    $noInterestMatch = true;
                }
            }

            $trip = [
                "full_name" => $fullName,
                "email" => $email,
                "season" => $seasonName,
                "duration" => $durationLabels[$duration],
                "days" => $numberOfDays,
                "companions" => $companionLabels[$companions],
                "travelers" => $numberOfTravelers,
                "destination" => $savedDestinationName,
                "region" => $destinationRegion,
                "best_season" => $bestSeason,
                "description" => $destinationDescription,
                "interests" => $interests
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Trip Recommendations</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body class="content-page">

<header>
    <h1>Saudi Seasonal Travel Guide</h1>
    <nav>
        <a href="HomePage.html">Home</a>
        <a href="seasons.php">Explore The Cities</a>
        <a href="experiences.php">Different Experiences</a>
        <a href="compare.html">Compare Destinations</a>
        <a href="plan.html">Plan Your Trip</a>
        <a href="my_trips.html">My Trips</a>
    </nav>
</header>

<div class="content-box">

    <?php if (!empty($errors)): ?>

        <h2>We Could Not Create Your Trip Plan</h2>

        <?php foreach ($errors as $error): ?>
            <p><?php echo escapeHtml($error); ?></p>
        <?php endforeach; ?>

        <p><a href="plan.html">Return to the trip form</a></p>

    <?php elseif ($trip !== null): ?>

        <h2>Your Trip Recommendations</h2>

        <p>
            Thank you, <?php echo escapeHtml($trip["full_name"]); ?>.
            Your trip plan has been saved.
        </p>

        <section>
            <h3>Your Trip Details</h3>

            <p>
                <strong>Destination:</strong>
                <?php echo escapeHtml($trip["destination"]); ?>,
                <?php echo escapeHtml($trip["region"]); ?> Region
            </p>

            <p>
                <strong>Season:</strong>
                <?php echo escapeHtml($trip["season"]); ?>
            </p>

            <p>
                <strong>Trip length:</strong>
                <?php echo escapeHtml($trip["duration"]); ?>
            </p>

            <p>
                <strong>Traveling with:</strong>
                <?php echo escapeHtml($trip["companions"]); ?>
            </p>

            <p>
                <strong>Number of travelers:</strong>
                <?php echo escapeHtml($trip["travelers"]); ?>
            </p>

            <p>
                <strong>Destination overview:</strong>
                <?php echo escapeHtml($trip["description"]); ?>
            </p>

            <p>
                <strong>Best season listed in our guide:</strong>
                <?php echo escapeHtml($trip["best_season"]); ?>
            </p>

            <?php if (!empty($trip["interests"])): ?>

                <p>
                    <strong>Your interests:</strong>

                    <?php
                    $selectedLabels = [];

                    foreach ($trip["interests"] as $interest) {
                        $selectedLabels[] = $interestLabels[$interest];
                    }

                    echo escapeHtml(implode(", ", $selectedLabels));
                    ?>
                </p>

            <?php else: ?>

                <p>
                    <strong>Your interests:</strong>
                    No specific interests selected
                </p>

            <?php endif; ?>
        </section>

        <section>
            <h3>Suggested Activities</h3>

            <?php if ($noInterestMatch): ?>

                <p>
                    There were no exact matches for the interests you selected,
                    so these are the available activities for
                    <?php echo escapeHtml($trip["destination"]); ?>.
                </p>

            <?php elseif (empty($matchingActivities)): ?>

                <p>
                    There are no activities saved for this destination yet.
                </p>

            <?php else: ?>

                <p>
                    These recommendations are based on the activities
                    currently saved in our guide.
                </p>

                <?php foreach ($matchingActivities as $index => $activity): ?>

                    <div>
                        <h4>Day <?php echo $index + 1; ?></h4>

                        <p>
                            <strong>
                                <?php echo escapeHtml($activity["name"]); ?>
                            </strong>
                        </p>

                        <?php if (trim($activity["description"]) !== ""): ?>

                            <p>
                                <?php echo escapeHtml($activity["description"]); ?>
                            </p>

                        <?php endif; ?>
                    </div>

                <?php endforeach; ?>

                <?php if (count($matchingActivities) < $trip["days"]): ?>

                    <p>
                        Your selected trip is longer than the activity list
                        currently available for this destination. You can
                        keep the remaining days flexible or revisit an
                        activity you enjoyed.
                    </p>

                <?php endif; ?>

            <?php endif; ?>
        </section>

        <p>
            You can view this saved trip later from the My Trips page
            using your email address.
        </p>

        <p><a href="my_trips.html">Go to My Trips</a></p>
        <p><a href="plan.html">Plan Another Trip</a></p>

    <?php endif; ?>

</div>

<footer>
    <a href="plan.html" class="prev-arrow">Back to Form</a>
    <a href="HomePage.html" class="next-arrow">Home</a>
</footer>

</body>
</html>
