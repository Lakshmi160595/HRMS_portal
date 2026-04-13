<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$employee_id=$_POST['employee_id'];
$name=$_POST['name'];
$department=$_POST['department'];
$designation=$_POST['designation'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$joining_date=$_POST['joining_date'];
$work_mode=$_POST['work_mode'];
$status=$_POST['status'];

$sql="INSERT INTO employees(employee_id,name,department,designation,phone,email,joining_date,work_mode,status)

VALUES('$employee_id','$name','$department','$designation','$phone','$email','$joining_date','$work_mode','$status')";

if($conn->query($sql)==TRUE){

echo "Employee Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>

<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Add Employee</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

Name<br>
<input type="text" name="name" required><br><br>

Department<br>
<input type="text" name="department"><br><br>

Designation<br>
<input type="text" name="designation"><br><br>

Phone<br>
<input type="text" name="phone"><br><br>

Email<br>
<input type="email" name="email"><br><br>

Joining Date<br>
<input type="date" name="joining_date"><br><br>

Work Mode<br>
<select name="work_mode">
<option>Onsite</option>
<option>Hybrid</option>
<option>WFH</option>
<option>Field</option>
</select><br><br>

Status<br>
<select name="status">
<option>Active</option>
<option>Inactive</option>
</select><br><br>

<button type="submit" name="submit">Add Employee</button>

</form>

<br>

<a href="view_employee.php">View Employees</a>

</body>
</html>
