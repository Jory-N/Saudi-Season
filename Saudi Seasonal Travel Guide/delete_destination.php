
<?php
include("db.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM destination WHERE id = $id";
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "Destination deleted successfully!";
        echo "<br><a href='view_destinations.php'>Back to Destinations</a>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
