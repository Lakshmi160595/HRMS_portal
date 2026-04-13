<?php
include("../config/db.php");

$sql="SELECT * FROM announcements ORDER BY created_at DESC";

$result=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Announcements</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Company Announcements</h2>

<a href="add_announcement.php">Add Announcement</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Title</th>
<th>Message</th>
<th>Type</th>
<th>Date</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['message']; ?></td>

<td><?php echo $row['type']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php

}

}

?>

</table>

</body>
</html>
