<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>HRMS Login</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>HRMS Login</h2>

<form action="process_login.php" method="POST">

Email<br>
<input type="email" name="email" required><br><br>

Password<br>
<input type="password" name="password" required><br><br>

<button type="submit">Login</button>

</form>

</body>
</html>
