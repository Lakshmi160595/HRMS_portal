<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$hr_name=$_POST['hr_name'];
$department=$_POST['department'];
$email=$_POST['email'];
$phone=$_POST['phone'];

$sql="INSERT INTO hr_profile
(hr_name,department,email,phone)

VALUES
('$hr_name','$department','$email','$phone')";

if($conn->query($sql)==TRUE){

echo "HR Profile Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}

$sql="SELECT * FROM hr_profile";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>HR Profile</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Add HR Profile</h2>

<form method="POST">

HR Name<br>
<input type="text" name="hr_name" required><br><br>

Department<br>
<input type="text" name="department"><br><br>

Email<br>
<input type="email" name="email"><br><br>

Phone<br>
<input type="text" name="phone"><br><br>

<button type="submit" name="submit">Save HR Profile</button>

</form>

<hr>

<h2>HR Profiles</h2>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>HR Name</th>
<th>Department</th>
<th>Email</th>
<th>Phone</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['hr_name']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
