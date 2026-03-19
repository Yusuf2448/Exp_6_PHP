<?php
include 'db.php';

$sql = "select * from users";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>User List</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Registered Users</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Password</th>
<th>Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['password']."</td>";
echo "<td>
<a href='edit.php?id=".$row['id']."'>Edit</a> |
<a href='delete.php?id=".$row['id']."'>Delete</a>
</td>";
echo "</tr>";

}

?>

</table>

<br>
<a href="index.php">Add New User</a>

</body>
</html>