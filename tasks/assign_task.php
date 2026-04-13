<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$employee_id=$_POST['employee_id'];
$title=$_POST['task_title'];
$description=$_POST['task_description'];
$assigned_by=$_POST['assigned_by'];
$deadline=$_POST['deadline'];

$status="Pending";

$sql="INSERT INTO tasks
(employee_id,task_title,task_description,status,assigned_by,deadline)

VALUES
('$employee_id','$title','$description','$status','$assigned_by','$deadline')";

if($conn->query($sql)==TRUE){

echo "Task Assigned Successfully";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Task</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Assign Task</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

Task Title<br>
<input type="text" name="task_title" required><br><br>

Task Description<br>
<textarea name="task_description"></textarea><br><br>

Assigned By<br>
<input type="text" name="assigned_by"><br><br>

Deadline<br>
<input type="date" name="deadline"><br><br>

<button type="submit" name="submit">Assign Task</button>

</form>

<br>

<a href="task_list.php">View Tasks</a>

</body>
</html>
