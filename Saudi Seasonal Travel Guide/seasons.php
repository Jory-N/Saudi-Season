<?php
require_once 'db.php';
$seasons = ['Winter', 'Spring', 'Summer', 'Autumn'];
$destinationsBySeason = [];
foreach ($seasons as $season) { $destinationsBySeason[$season] = []; }
$result = mysqli_query($con, "SELECT id, name, description, best_season FROM destination ORDER BY name");
if (!$result) { die('Unable to load destinations: ' . htmlspecialchars(mysqli_error($con))); }
while ($row = mysqli_fetch_assoc($result)) {
    $best = trim($row['best_season'] ?? '');
    $matched = false;
    foreach ($seasons as $season) {
        if (strcasecmp($best, $season) === 0 ||
            (strcasecmp($best, 'Autumn/Winter') === 0 && in_array($season, ['Autumn','Winter'])) ||
            (strcasecmp($best, 'Spring/Summer') === 0 && in_array($season, ['Spring','Summer'])) ||
            (strcasecmp($best, 'All') === 0)) {
            $destinationsBySeason[$season][] = $row;
            $matched = true;
        }
    }
    if (!$matched) { $destinationsBySeason['Winter'][] = $row; }
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Explore The Cities</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body class="content-page">
<header>
    <h1>Saudi Seasonal Travel Guide</h1>
    <nav>
        <a href="HomePage.html">Home | </a>
        <a href="seasons.php">Explore The Cities | </a>
        <a href="experiences.php">Different Experiences | </a>
        <a href="compare.html">Compare Destinations | </a>
        <a href="plan.html">Plan Your Trip | </a>
        <a href="my_trips.html">My Trips </a>
    </nav>
</header>
<div class="content-box">
    <h2>Explore The Cities</h2>
    <p>Every season reveals a different side of Saudi Arabia. Discover the best destinations to visit throughout the year.</p>
    <label for="seasonFilter">Choose a season:</label>
    <select id="seasonFilter" onchange="filterSeasons(this.value)">
        <option>All</option><option>Winter</option><option>Spring</option><option>Summer</option><option>Autumn</option>
    </select>
    <p id="seasonCount"></p>
    <?php
    $descriptions = [
        'Winter' => 'Enjoy cool weather, cultural attractions, heritage sites, and beautiful outdoor destinations.',
        'Spring' => 'Spring is perfect for enjoying nature, mountain views, and pleasant outdoor weather.',
        'Summer' => "Escape the summer heat by visiting Saudi Arabia's cooler mountain destinations.",
        'Autumn' => 'Autumn brings comfortable weather for coastal trips, city experiences, and outdoor exploration.'
    ];
    foreach ($seasons as $season): ?>
    <section id="<?php echo h($season); ?>">
        <h3><?php echo h($season); ?></h3>
        <p><?php echo h($descriptions[$season]); ?></p>
        <?php if (count($destinationsBySeason[$season]) > 0): ?>
        <ul>
            <?php foreach ($destinationsBySeason[$season] as $destination): ?>
            <li><strong><?php echo h($destination['name']); ?></strong> — <?php echo h($destination['description']); ?></li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No destinations are currently available for this season.</p>
        <?php endif; ?>
    </section>
    <?php endforeach; ?>
</div>
<footer>
    <a href="HomePage.html" class="prev-arrow">← Previous Page</a>
    <a href="experiences.php" class="next-arrow">Next Page →</a>
</footer>
<script src="interactions.js"></script>
<script>initializeSeasons();</script>
</body>
</html>
