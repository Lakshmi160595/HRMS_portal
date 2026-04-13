<?php
include("../config/db.php");

$sql="SELECT * FROM attendance ORDER BY date DESC";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Attendance Report</h2>

<a href="checkin.php">Check In</a>
<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Employee ID</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Method</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['check_in']; ?></td>
<td><?php echo $row['check_out']; ?></td>
<td><?php echo $row['method']; ?></td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
