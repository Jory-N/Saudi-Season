
<?php
include("db.php");

$query = "SELECT * FROM destination";
$result = mysqli_query($con, $query);
?>

<h2>All Destinations</h2>
<a href="add_destination.php">+ Add New Destination</a>
<br><br>

<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Best Season</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['best_season']; ?></td>

    <td>
        <a href="update_destination.php?id=<?php echo $row['id']; ?>">
            Update
        </a>

        |

        <a href="delete_destination.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this destination?');">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>
