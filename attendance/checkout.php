<?php
include("../config/db.php");

if(isset($_POST['checkout'])){

$employee_id=$_POST['employee_id'];

$check_out=date("Y-m-d H:i:s");
$date=date("Y-m-d");

$sql="UPDATE attendance

SET check_out='$check_out'

WHERE employee_id='$employee_id'
AND date='$date'
AND check_out IS NULL";

if($conn->query($sql)==TRUE){

echo "Check-out Successful";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Check Out</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Employee Check-Out</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

<button type="submit" name="checkout">Check Out</button>

</form>

<br>

<a href="checkin.php">Go to Check-In</a><br>
<a href="attendance_report.php">Attendance Report</a>

</body>
</html>
