<?php

include("../config/db.php");

$id=$_GET['id'];

$sql="DELETE FROM employees WHERE id=$id";

if($conn->query($sql)==TRUE){

header("Location:view_employee.php");

}else{

echo "Error deleting employee";

}

?>
