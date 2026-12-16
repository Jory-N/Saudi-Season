<?php

include("db.php");

if (isset($_POST['add'])) {
    $destination_id = $_POST['destination_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $interest = $_POST['interest'];
    $query = "INSERT INTO activities

    (destination_id, name, description, interest)

    VALUES ('$destination_id', '$name', '$description', '$interest')";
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

    Interest:
    <select name="interest" required>
        <option value="">Select Interest</option>
        <option value="Heritage & Culture">Heritage & Culture</option>
        <option value="Nature">Nature</option>
        <option value="Sea & Beaches">Sea & Beaches</option>
        <option value="Adventure">Adventure</option>
        <option value="City Experiences">City Experiences</option>
    </select>

    <br><br>

    <input type="submit" name="add" value="Add Activity">

</form>


