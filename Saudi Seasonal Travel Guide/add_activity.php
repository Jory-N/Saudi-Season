
<?php
include("db.php");

if (isset($_POST['add'])) {

    $destination_id = $_POST['destination_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    $query = "INSERT INTO activities
    (destination_id, name, description)
    VALUES ('$destination_id', '$name', '$description')";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo "Activity added successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

$destinations = mysqli_query($con, "SELECT * FROM destination");
?>

<h2>Add New Activity</h2>

<form method="POST">

    Destination:
    <select name="destination_id" required>
        <option value="">Select Destination</option>

        <?php while ($row = mysqli_fetch_assoc($destinations)) { ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name']; ?>
            </option>
        <?php } ?>

    </select>

    <br><br>

    Activity Name:
    <input type="text" name="name" required>

    <br><br>

    Description:
    <textarea name="description"></textarea>

    <br><br>

    <input type="submit" name="add" value="Add Activity">

</form>
