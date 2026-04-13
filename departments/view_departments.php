<?php
include("../config/db.php");

$sql="SELECT * FROM departments";
$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Departments List</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Departments</h2>

<a href="add_department.php">Add New Department</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Department Name</th>
<th>Description</th>
<th>Created</th>
<th>Actions</th>
</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['department_name']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>

<a href="edit_department.php?id=<?php echo $row['id']; ?>">Edit</a>

|

<a href="delete_department.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php
}
}
?>

</table>

</body>
</html>
