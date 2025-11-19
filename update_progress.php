<?php
include("db/connect.php");

if(isset($_POST['update'])){
    $id = $_POST['task_id'];
    $p  = $_POST['progress'];

    // SAFER QUERY (prevents locking issues)
    $sql = "UPDATE tasks SET progress='$p' WHERE id='$id'";
    mysqli_query($conn, $sql);

    echo "Progress Updated!";
}

$tasks = mysqli_query($conn, "SELECT * FROM tasks");
?>
<form method="POST">
    <select name="task_id">
        <?php while($t = mysqli_fetch_assoc($tasks)){ ?>
            <option value="<?= $t['id'] ?>"><?= $t['task'] ?></option>
        <?php } ?>
    </select>

    <input type="number" name="progress" placeholder="0-100">
    <button name="update">U

