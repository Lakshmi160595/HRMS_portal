<?php

include("../config/db.php");

$id=$_GET['id'];

$sql="DELETE FROM departments WHERE id=$id";

if($conn->query($sql)==TRUE){

header("Location:view_departments.php");

}else{

echo "Error deleting record";

}

?>
