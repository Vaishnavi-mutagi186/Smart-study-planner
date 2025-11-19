<?php 
include("db/connect.php");

$tasks = mysqli_query($conn,
"SELECT *, 
 DATEDIFF(due_date, CURDATE()) AS days_left
 FROM tasks
 ORDER BY days_left ASC");

echo "<h2>Today's Study Plan</h2>";

while($t = mysqli_fetch_assoc($tasks)){
    if($t['days_left'] <= 0){
        echo "<p>⚠️ ".$t['task']." is overdue!</p>";
    } else {
        $per_day = $t['study_hours'] / $t['days_left'];
        echo "<p><b>".$t['subject']."</b> → Study <b>"
             .round($per_day,1)." hrs</b> today</p>";
    }
}
?>
