<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$title=$_POST['title'];
$message=$_POST['message'];
$type=$_POST['type'];

$sql="INSERT INTO announcements(title,message,type)

VALUES('$title','$message','$type')";

if($conn->query($sql)==TRUE){

echo "Announcement Added Successfully";

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Announcement</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Add Announcement</h2>

<form method="POST">

Title<br>
<input type="text" name="title" required><br><br>

Message<br>
<textarea name="message" rows="5" cols="40"></textarea><br><br>

Type<br>
<select name="type">

<option>Meeting</option>
<option>Anniversary</option>
<option>General</option>

</select>

<br><br>

<button type="submit" name="submit">Add Announcement</button>

</form>

<br>

<a href="view_announcement.php">View Announcements</a>

</body>
</html>
