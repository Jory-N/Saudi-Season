
<?php
include("db.php");

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $best_season = $_POST['best_season'];

$query = "INSERT INTO destination
    (name, description, best_season)
    VALUES ('$name', '$description', '$best_season')";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo "Destination added successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<form method="POST">
    Destination Name:
    <input type="text" name="name" required>
    <br><br>

    Description:
    <textarea name="description" required></textarea>
    <br><br>

    Best Season:
    <input type="text" name="best_season" required>
    <br><br>

    <input type="submit" name="add" value="Add Destination">
</form>
