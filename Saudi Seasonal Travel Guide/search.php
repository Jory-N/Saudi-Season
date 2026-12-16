<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body class="content-page">

<header>
    <h1>Saudi Seasonal Travel Guide</h1>

    <nav>
        <a href="HomePage.html">Home | </a>
        <a href="seasons.php">Explore The Cities | </a>
        <a href="experiences.php">Different Experiences | </a>
        <a href="compare.html">Compare Destinations | </a>
        <a href="plan.html">Plan Your Trip</a>
    </nav>
</header>

<div class="content-box">

    <h2>Recommended Destinations</h2>

<?php
include 'db.php';

if (isset($_GET['interest'])) {

    $interest = mysqli_real_escape_string($con, $_GET['interest']);

    $sql = "SELECT activities.name, destination.name AS destination_name
            FROM activities
            INNER JOIN destination
            ON activities.destination_id = destination.id
            WHERE activities.interest = '$interest'";

    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        echo '<h3>' . htmlspecialchars($interest) . '</h3>';
        echo '<ul>';

        while ($row = mysqli_fetch_assoc($result)) {

            echo '<li>';
            echo htmlspecialchars($row['name']);
            echo ' - ';
            echo htmlspecialchars($row['destination_name']);
            echo '</li>';
        }
        echo '</ul>';
    } else {

        echo '<p>No activities found for this interest.</p>';
    }
} else {
    echo '<p>Please select an interest.</p>';

}
?>

    <a href="experiences.php">Back to Different Experiences</a>

    <p><a href="compare.html">Compare Destinations</a></p>

    <p><a href="plan.html">Plan Your Trip</a></p>

</div>

</body>
</html>
