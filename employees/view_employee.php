<?php
include("../config/db.php");

$sql="SELECT * FROM employees";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Employee List</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Employee List</h2>

<a href="add_employee.php">Add New Employee</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Employee ID</th>
<th>Name</th>
<th>Department</th>
<th>Designation</th>
<th>Phone</th>
<th>Email</th>
<th>Joining Date</th>
<th>Work Mode</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['employee_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['designation']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['joining_date']; ?></td>
<td><?php echo $row['work_mode']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<a href="edit_employee.php?id=<?php echo $row['id']; ?>">Edit</a> |

<a href="delete_employee.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
