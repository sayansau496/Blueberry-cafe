<?php

$conn = mysqli_connect('localhost','root','','coffee');

if(!$conn)
{
	die('Connection failed!'.mysqli_error($conn));
}

//$name = $_POST['name'];
$name = $_POST['name'];
$username = $_POST['username'];
$password = $_POST['password'];
$emailid = $_POST['emailid'];
$contact = $_POST['contact'];
$city = $_POST['city'];
$pincode = $_POST['pincode'];

$sql = "INSERT INTO register(name,username,password,emailid,contact,city,pincode) VALUES('$name','$username','$password','$emailid','$contact','$city','$pincode')";

if(mysqli_query($conn,$sql))
{
	echo "Registerd Successfully";
}
else
{
	echo mysqli_error($conn);
}

?>

<h1 align="center"> Please Choose your menu for oder</h1>
<a href="page2.php">Menu Items</a>