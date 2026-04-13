<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$employee_id=$_POST['employee_id'];
$basic=$_POST['basic'];
$hra=$_POST['hra'];
$esi=$_POST['esi'];
$pf=$_POST['pf'];
$special=$_POST['special_allowance'];
$bonus=$_POST['bonus'];
$deductions=$_POST['deductions'];

$net_pay = ($basic + $hra + $special + $bonus) - ($esi + $pf + $deductions);

$sql="INSERT INTO salary
(employee_id,basic,hra,esi,pf,special_allowance,bonus,deductions,net_pay)

VALUES
('$employee_id','$basic','$hra','$esi','$pf','$special','$bonus','$deductions','$net_pay')";

if($conn->query($sql)==TRUE){

echo "Salary Structure Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Salary Structure</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Salary Structure</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

Basic Salary<br>
<input type="number" name="basic"><br><br>

HRA<br>
<input type="number" name="hra"><br><br>

ESI<br>
<input type="number" name="esi"><br><br>

PF<br>
<input type="number" name="pf"><br><br>

Special Allowance<br>
<input type="number" name="special_allowance"><br><br>

Bonus<br>
<input type="number" name="bonus"><br><br>

Deductions<br>
<input type="number" name="deductions"><br><br>

<button type="submit" name="submit">Save Salary Structure</button>

</form>

<br>

<a href="generate_salary.php">Generate Salary</a>

</body>
</html>
