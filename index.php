<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>User Registration Form</h2>

<form action="insert.php" method="POST">

Name:<br>
<input type="text" name="name" required><br><br>

Email:<br>
<input type="email" name="email" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

<input type="submit" value="Register">

</form>

<br>
<a href="display.php">View Users</a>

</body>
</html>