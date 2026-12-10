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
        <a href="seasons.html">Explore The Cities | </a>
        <a href="experiences.html">Different Experiences | </a>
        <a href="compare.html">Compare Destinations | </a>
        <a href="plan.html">Plan Your Trip</a>
    </nav>
</header>

<div class="content-box">

    <h2>Recommended Destinations</h2>

<?php
if (isset($_GET['interest'])) {
    $interest = $_GET['interest'];
    $cities = array();

    if ($interest == 'Heritage & Culture') {
        $cities = array('AlUla', 'Riyadh', 'Jeddah', 'Al-Ahsa');
    } elseif ($interest == 'Nature') {
        $cities = array('Abha', 'Al-Ahsa', 'Al-Baha', 'Taif');
    } elseif ($interest == 'Sea & Beaches') {
        $cities = array('Jeddah', 'Al-Khobar');
    } elseif ($interest == 'Adventure') {
        $cities = array('Abha', 'AlUla', 'Al-Baha');
    } elseif ($interest == 'City Experiences') {
        $cities = array('Riyadh', 'Jeddah', 'Al-Khobar');
    }

    if (count($cities) > 0) {
        echo '<h3>' . $interest . '</h3>';
        echo '<ul>';

        foreach ($cities as $city) {
            echo '<li>' . $city . '</li>';
        }

        echo '</ul>';
    } else {
        echo '<p>Please select a valid interest.</p>';
    }
} else {
    echo '<p>Please select an interest.</p>';
}
?>

    <a href="experiences.html">Back to Different Experiences</a>

    <p><a href="compare.html">Compare Destinations</a></p>

    <p><a href="plan.html">Plan Your Trip</a></p>

</div>

</body>
</html>
