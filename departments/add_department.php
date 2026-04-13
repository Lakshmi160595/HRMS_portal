<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$department_name=$_POST['department_name'];
$description=$_POST['description'];

$sql="INSERT INTO departments (department_name,description)
VALUES ('$department_name','$description')";

if($conn->query($sql)==TRUE){

echo "Department Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Department</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Add Department</h2>

<form method="POST">

Department Name<br>
<input type="text" name="department_name" required><br><br>

Description<br>
<textarea name="description"></textarea><br><br>

<button type="submit" name="submit">Add Department</button>

</form>

<br>

<a href="view_departments.php">View Departments</a>

</body>
</html>
