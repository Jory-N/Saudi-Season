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
<h2>Your Trip Summary</h2>
<?php
if (isset($_POST['season'], $_POST['duration'], $_POST['companions'], $_POST['destination'])) {
    $seasons = array('winter'=>'Winter', 'spring'=>'Spring', 'summer'=>'Summer', 'autumn'=>'Autumn');
    $durations = array('1-2'=>'1-2 days', '3-4'=>'3-4 days', '5+'=>'5+ days');
    $companions = array('solo'=>'Solo', 'friends'=>'Friends', 'family'=>'Family');
    $destinations = array('riyadh'=>'Riyadh', 'alula'=>'AlUla', 'alahsa'=>'Al-Ahsa', 'alkhobar'=>'Al-Khobar', 'abha'=>'Abha', 'albaha'=>'Al-Baha', 'taif'=>'Taif', 'jeddah'=>'Jeddah');
    $interests = array('nature'=>'Nature', 'heritage'=>'Heritage &amp; Culture', 'adventure'=>'Adventure', 'beaches'=>'Beaches', 'city'=>'City experiences');
    if (is_string($_POST['season']) && is_string($_POST['duration']) && is_string($_POST['companions']) && is_string($_POST['destination']) && isset($seasons[$_POST['season']], $durations[$_POST['duration']], $companions[$_POST['companions']], $destinations[$_POST['destination']])) {
        echo '<p>Season: ' . $seasons[$_POST['season']] . '</p>';
        echo '<p>Trip length: ' . $durations[$_POST['duration']] . '</p>';
        echo '<p>Traveling with: ' . $companions[$_POST['companions']] . '</p>';
        echo '<p>Destination: ' . $destinations[$_POST['destination']] . '</p>';
        echo '<h3>Interests</h3>';
        if (isset($_POST['interests']) && is_array($_POST['interests'])) {
            echo '<ul>';
            foreach ($_POST['interests'] as $interest) {
                if (is_string($interest) && isset($interests[$interest])) {
                    echo '<li>' . $interests[$interest] . '</li>';
                }
            }
            echo '</ul>';
        } else {
            echo '<p>No interests selected.</p>';
        }
        echo '<p>Your trip details have been received.</p>';
    } else {
        echo '<p>Please enter valid trip details.</p>';
    }
} else {
    echo '<p>Please complete the trip form.</p>';
}
?>
<a href="plan.html">Back to Plan Your Trip</a>
</div>
</body>
</html>
