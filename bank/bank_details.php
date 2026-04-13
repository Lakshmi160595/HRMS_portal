<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$employee_id=$_POST['employee_id'];
$bank_name=$_POST['bank_name'];
$account_number=$_POST['account_number'];
$ifsc=$_POST['ifsc_code'];
$branch=$_POST['branch'];

$sql="INSERT INTO bank_details
(employee_id,bank_name,account_number,ifsc_code,branch)

VALUES
('$employee_id','$bank_name','$account_number','$ifsc','$branch')";

if($conn->query($sql)==TRUE){

echo "Bank Details Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}

$sql="SELECT * FROM bank_details";
$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Bank Details</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Add Employee Bank Details</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" required><br><br>

Bank Name<br>
<input type="text" name="bank_name" required><br><br>

Account Number<br>
<input type="text" name="account_number" required><br><br>

IFSC Code<br>
<input type="text" name="ifsc_code" required><br><br>

Branch<br>
<input type="text" name="branch"><br><br>

<button type="submit" name="submit">Save Bank Details</button>

</form>

<hr>

<h2>Employee Bank Records</h2>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Employee ID</th>
<th>Bank Name</th>
<th>Account Number</th>
<th>IFSC</th>
<th>Branch</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['bank_name']; ?></td>
<td><?php echo $row['account_number']; ?></td>
<td><?php echo $row['ifsc_code']; ?></td>
<td><?php echo $row['branch']; ?></td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
