
<?php
include("db.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM activities WHERE id = $id";
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "Activity deleted successfully!";
        echo "<br><a href='view_activities.php'>Back to Activities</a>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
