<?php include("db/connect.php"); ?>

<form method="POST">
    Subject: <input type="text" name="subject"><br>
    Task: <input type="text" name="task"><br>
    Due Date: <input type="date" name="due_date"><br>
    Study Hours: <input type="number" name="hours"><br>
    <button type="submit" name="save">Add Task</button>
</form>

<?php
if(isset($_POST['save'])){
    $s = $_POST['subject'];
    $t = $_POST['task'];
    $d = $_POST['due_date'];
    $h = $_POST['hours'];

    $sql = "INSERT INTO tasks(subject, task, due_date, study_hours)
            VALUES('$s','$t','$d','$h')";
    mysqli_query($conn,$sql);

    echo "Task Added Successfully!";
}
?>
