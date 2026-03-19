<?php

include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "insert into users(name,email,password)
values('$name','$email','$password')";

if(mysqli_query($conn,$sql)){
    echo "User Registered Successfully<br>";
    echo "<a href='display.php'>View Users</a>";
}
else{
    echo "Error: " . mysqli_error($conn);
}

?>