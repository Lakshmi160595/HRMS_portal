<?php
include("../config/db.php");

$id=$_GET['id'];

$sql="SELECT * FROM employees WHERE id=$id";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$employee_id=$_POST['employee_id'];
$name=$_POST['name'];
$department=$_POST['department'];
$designation=$_POST['designation'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$joining_date=$_POST['joining_date'];
$work_mode=$_POST['work_mode'];
$status=$_POST['status'];

$update="UPDATE employees SET

employee_id='$employee_id',
name='$name',
department='$department',
designation='$designation',
phone='$phone',
email='$email',
joining_date='$joining_date',
work_mode='$work_mode',
status='$status'

WHERE id=$id";

if($conn->query($update)==TRUE){

header("Location:view_employee.php");

}else{

echo "Error updating";

}

}
?>

<h2>Edit Employee</h2>

<form method="POST">

Employee ID<br>
<input type="text" name="employee_id" value="<?php echo $row['employee_id']; ?>"><br><br>

Name<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Department<br>
<input type="text" name="department" value="<?php echo $row['department']; ?>"><br><br>

Designation<br>
<input type="text" name="designation" value="<?php echo $row['designation']; ?>"><br><br>

Phone<br>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

Email<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

Joining Date<br>
<input type="date" name="joining_date" value="<?php echo $row['joining_date']; ?>"><br><br>

Work Mode<br>
<select name="work_mode">

<option <?php if($row['work_mode']=="Onsite") echo "selected"; ?>>Onsite</option>
<option <?php if($row['work_mode']=="Hybrid") echo "selected"; ?>>Hybrid</option>
<option <?php if($row['work_mode']=="WFH") echo "selected"; ?>>WFH</option>
<option <?php if($row['work_mode']=="Field") echo "selected"; ?>>Field</option>

</select>

<br><br>

Status<br>
<select name="status">

<option <?php if($row['status']=="Active") echo "selected"; ?>>Active</option>
<option <?php if($row['status']=="Inactive") echo "selected"; ?>>Inactive</option>

</select>

<br><br>

<button name="update">Update Employee</button>

</form>
