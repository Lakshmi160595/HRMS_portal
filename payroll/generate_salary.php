<?php
include("../config/db.php");

$sql="SELECT * FROM salary";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Generate Salary</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Salary Records</h2>

<a href="salary_structure.php">Add Salary Structure</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Employee ID</th>
<th>Basic</th>
<th>HRA</th>
<th>ESI</th>
<th>PF</th>
<th>Special Allowance</th>
<th>Bonus</th>
<th>Deductions</th>
<th>Net Pay</th>
<th>Payslip</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['basic']; ?></td>
<td><?php echo $row['hra']; ?></td>
<td><?php echo $row['esi']; ?></td>
<td><?php echo $row['pf']; ?></td>
<td><?php echo $row['special_allowance']; ?></td>
<td><?php echo $row['bonus']; ?></td>
<td><?php echo $row['deductions']; ?></td>
<td><?php echo $row['net_pay']; ?></td>

<td>
<a href="payslip.php?id=<?php echo $row['id']; ?>">View Payslip</a>
</td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
