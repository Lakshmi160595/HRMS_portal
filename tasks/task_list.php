<?php
include("../config/db.php");

$sql="SELECT * FROM tasks ORDER BY deadline ASC";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Task List</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Task List</h2>

<a href="assign_task.php">Assign New Task</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Employee ID</th>
<th>Task Title</th>
<th>Description</th>
<th>Status</th>
<th>Assigned By</th>
<th>Deadline</th>
<th>Update</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['task_title']; ?></td>
<td><?php echo $row['task_description']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['assigned_by']; ?></td>
<td><?php echo $row['deadline']; ?></td>

<td>
<a href="update_task.php?id=<?php echo $row['id']; ?>">Update</a>
</td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
