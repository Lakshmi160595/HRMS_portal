<?php
include("../config/db.php");

$id=$_GET['id'];

$sql="SELECT * FROM tasks WHERE id=$id";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$status=$_POST['status'];

$update="UPDATE tasks SET status='$status' WHERE id=$id";

if($conn->query($update)==TRUE){

header("Location:task_list.php");

}else{

echo "Error updating task";

}

}

?>

<h2>Update Task Status</h2>

<form method="POST">

Task Title<br>
<input type="text" value="<?php echo $row['task_title']; ?>" readonly><br><br>

Employee ID<br>
<input type="text" value="<?php echo $row['employee_id']; ?>" readonly><br><br>

Status<br>
<select name="status">

<option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>

<option <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>

<option <?php if($row['status']=="Completed") echo "selected"; ?>>Completed</option>

</select>

<br><br>

<button name="update">Update Task</button>

</form>
