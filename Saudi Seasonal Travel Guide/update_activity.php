
<?php
include("db.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "SELECT * FROM activities WHERE id = $id";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    $query = "UPDATE activities SET
        name = '$name',
        description = '$description'
        WHERE id = $id";

    $result = mysqli_query($con, $query);

    if ($result) {
    echo "Activity updated successfully!";
    echo "<br><br><a href='view_activities.php'>Back to Activities</a>";
   } 
else {
    echo "Error: " . mysqli_error($con);
   }
 }
?>

<h2>Update Activity</h2>

<form method="POST">

    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">

    Activity Name:
    <input type="text" name="name"
           value="<?php echo $row['name']; ?>">

    <br><br>

    Description:
    <textarea name="description"><?php echo $row['description']; ?></textarea>

    <br><br>

    <input type="submit" name="update" value="Update">

</form>
