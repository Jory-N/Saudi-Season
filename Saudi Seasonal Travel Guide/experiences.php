<?php
require_once 'db.php';
$query = "SELECT activities.id, activities.name AS activity_name, activities.description AS activity_description, destination.name AS destination_name
          FROM activities
          INNER JOIN destination ON activities.destination_id = destination.id
          ORDER BY destination.name, activities.name";
$result = mysqli_query($con, $query);
if (!$result) { die('Unable to load activities: ' . htmlspecialchars(mysqli_error($con))); }
$activitiesByDestination = [];
while ($row = mysqli_fetch_assoc($result)) { $activitiesByDestination[$row['destination_name']][] = $row; }
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Different Experiences</title>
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
    <h2>Different Experiences</h2>
    <p>Saudi Arabia offers many different experiences. Discover activities available at each destination.</p>
    <form action="search.php" method="get">
        <label for="interest">Search destinations by interest:</label>
        <select id="interest" name="interest">
            <option>Heritage &amp; Culture</option><option>Nature</option><option>Sea &amp; Beaches</option><option>Adventure</option><option>City Experiences</option>
        </select>
        <input type="submit" value="Search">
    </form>
    <h3>My Travel Bucket List</h3>
    <p id="activityCount">0 activities selected</p>
    <ul id="bucketList"></ul>
    <button type="button" onclick="clearActivities()">Clear List</button>
    <h3>Activities from Our Guide</h3>
    <?php if (count($activitiesByDestination) > 0): ?>
        <?php foreach ($activitiesByDestination as $destinationName => $activities): ?>
        <section class="experience">
            <h3><?php echo h($destinationName); ?></h3>
            <ul>
                <?php foreach ($activities as $activity): ?>
                <li>
                    <strong><?php echo h($activity['activity_name']); ?></strong>
                    <?php if (trim((string)$activity['activity_description']) !== ''): ?>
                        — <?php echo h($activity['activity_description']); ?>
                    <?php endif; ?>
                    <button type="button" onclick="addActivity(this)">Add</button>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No activities have been added yet. Please check back later.</p>
    <?php endif; ?>
</div>
<footer>
    <a href="seasons.php" class="prev-arrow">← Previous Page</a>
    <a href="compare.html" class="next-arrow">Next Page →</a>
</footer>
<script src="interactions.js"></script>
</body>
</html>
