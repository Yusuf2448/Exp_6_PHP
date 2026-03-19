<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"select * from users where id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "update users set
name='$name',
email='$email',
password='$password'
where id=$id";

mysqli_query($conn,$sql);

header("Location: display.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

Name:<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

Password:<br>
<input type="text" name="password" value="<?php echo $row['password']; ?>"><br><br>

<input type="submit" name="update" value="Update">

</form>

</body>
</html>