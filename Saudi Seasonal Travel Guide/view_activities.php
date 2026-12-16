
<?php
include("db.php");

$query = "SELECT activities.*, destination.name AS destination_name
          FROM activities
          JOIN destination
          ON activities.destination_id = destination.id";

$result = mysqli_query($con, $query);
?>

<h2>All Activities</h2>
 <a href="add_activity.php">+ Add New Activity</a>
<br><br>

<table border="1">

<tr>
    <th>ID</th>
    <th>Activity Name</th>
    <th>Description</th>
    <th>Destination</th>
    <th>Interest</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['interest']; ?></td>
    <td><?php echo $row['destination_name']; ?></td>

    <td>
        <a href="update_activity.php?id=<?php echo $row['id']; ?>">
            Update
        </a>

        |

        <a href="delete_activity.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this activity?');">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>
