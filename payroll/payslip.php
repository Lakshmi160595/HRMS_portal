<?php
include("../config/db.php");

$id=$_GET['id'];

$sql="SELECT * FROM salary WHERE id=$id";

$result=$conn->query($sql);

$row=$result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
<title>Payslip</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Employee Payslip</h2>

<table border="1" cellpadding="10">

<tr>
<td>Employee ID</td>
<td><?php echo $row['employee_id']; ?></td>
</tr>

<tr>
<td>Basic Salary</td>
<td><?php echo $row['basic']; ?></td>
</tr>

<tr>
<td>HRA</td>
<td><?php echo $row['hra']; ?></td>
</tr>

<tr>
<td>ESI</td>
<td><?php echo $row['esi']; ?></td>
</tr>

<tr>
<td>PF</td>
<td><?php echo $row['pf']; ?></td>
</tr>

<tr>
<td>Special Allowance</td>
<td><?php echo $row['special_allowance']; ?></td>
</tr>

<tr>
<td>Bonus</td>
<td><?php echo $row['bonus']; ?></td>
</tr>

<tr>
<td>Deductions</td>
<td><?php echo $row['deductions']; ?></td>
</tr>

<tr>
<td><b>Net Pay</b></td>
<td><b><?php echo $row['net_pay']; ?></b></td>
</tr>

</table>

<br>

<a href="generate_salary.php">Back</a>

</body>
</html>
