<?php

session_start();

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
}

?>

<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<h3>Role: <?php echo $_SESSION['role']; ?></h3>

<a href="../auth/logout.php">Logout</a>

<hr>

<h3>HRMS Modules</h3>

<ul>

<li>Employee Management</li>
<li>Attendance System</li>
<li>Payroll System</li>
<li>Bank Details</li>
<li>Task Management</li>
<li>Announcements</li>
<li>HR Profile</li>

</ul>

