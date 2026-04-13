<?php
include("../config/db.php");

$id=$_GET['id'];

$sql="SELECT * FROM departments WHERE id=$id";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$department_name=$_POST['department_name'];
$description=$_POST['description'];

$update="UPDATE departments SET
department_name='$department_name',
description='$description'
WHERE id=$id";

if($conn->query($update)==TRUE){

header("Location:view_departments.php");

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Department</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Edit Department</h2>

<form method="POST">

Department Name<br>
<input type="text" name="department_name"
value="<?php echo $row['department_name']; ?>"><br><br>

Description<br>
<textarea name="description"><?php echo $row['description']; ?></textarea><br><br>

<button type="submit" name="update">Update</button>

</form>

</body>
</html>
