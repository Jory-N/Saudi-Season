
<?php
include("db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM destination WHERE id = $id";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $description = $_POST['description'];
    $best_season = $_POST['best_season'];

    $query = "UPDATE destination SET
        description = IF('$description' = '', description, '$description'),
        best_season = IF('$best_season' = '', best_season, '$best_season')
        WHERE id = $id";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo "Destination updated successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<h2>Update Destination</h2>

<form method="POST">

    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">

    Description:
    <textarea name="description"
              placeholder="Enter new description"></textarea>

    <br><br>

    Best Season:
    <input type="text" name="best_season"
           placeholder="Enter new season">

    <br><br>

    <input type="submit" name="update" value="Update">

</form>
