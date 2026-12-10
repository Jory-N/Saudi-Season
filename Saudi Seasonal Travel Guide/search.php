<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel Results</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body class="content-page">

  <header>
    <h1>Saudi Seasonal Travel Guide </h1>
        <nav>
            <a href="HomePage.html">Home | </a>
            <a href="seasons.html">Explore The Cities | </a>
            <a href="experiences.html">Different Experiences | </a>
            <a href="compare.html">Compare Destinations | </a>
            <a href="plan.html">Plan Your Trip </a>
        </nav>
        </header>
  
  <div class="content-box">
<h2>Search Results</h2>
<?php
if (isset($_GET['season'])) {
    $season = $_GET['season'];
    $cities = array();
    if ($season == 'Winter') {
        $cities = array('Riyadh', 'AlUla', 'Al-Ahsa', 'Al-Khobar', 'Jeddah');
    } elseif ($season == 'Spring') {
        $cities = array('Al-Baha', 'Taif');
    } elseif ($season == 'Summer') {
        $cities = array('Abha', 'Al-Baha');
    } elseif ($season == 'Autumn') {
        $cities = array('Al-Khobar', 'Jeddah');
    }
    if (count($cities) > 0) {
        echo '<h3>' . $season . '</h3><ul>';
        foreach ($cities as $city) {
            echo '<li>' . $city . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>Please select a valid season.</p>';
    }
} else {
    echo '<p>Please select a season.</p>';
}
?>
<a href="seasons.html">Back to Explore The Cities</a>
</div>
</body>
</html>
