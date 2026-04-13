<?php
include("../config/db.php");

if(isset($_POST['checkin'])){

$employee_id=$_POST['employee_id'];
$method=$_POST['method'];

$date=date("Y-m-d");
$check_in=date("Y-m-d H:i:s");

$sql="INSERT INTO attendance(employee_id,check_in,method,date)

VALUES('$employee_id','$check_in','$method','$date')";

if($conn->query($sql)==TRUE){

echo "Check-in Successful";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Check In</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Employee Check-In</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

Method<br>
<select name="method">

<option>Manual</option>
<option>Biometric</option>

</select>

<br><br>

<button type="submit" name="checkin">Check In</button>

</form>

<br>

<a href="checkout.php">Go to Check-Out</a><br>
<a href="attendance_report.php">Attendance Report</a>

</body>
</html>
