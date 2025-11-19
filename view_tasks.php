<?php 
include("db/connect.php");
$result = mysqli_query($conn, "SELECT * FROM tasks");
?>

<h2>Your Tasks</h2>
<table border="1">
<tr>
    <th>Subject</th>
    <th>Task</th>
    <th>Due Date</th>
    <th>Study Hours</th>
    <th>Progress</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['task'] ?></td>
    <td><?= $row['due_date'] ?></td>
    <td><?= $row['study_hours'] ?> hrs</td>
    <td><?= $row['progress'] ?>%</td>
</tr>
<?php } ?>

</table>
