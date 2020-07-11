<?php 
session_start();
require_once "connectDB.php";

$sql = "Select * from candidate";
$user=$_POST["user"];
$password=$_POST["password"];

$res = mysqli_query($conn, $sql);
$count=0;
while ($row = $res->fetch_assoc()) 
{
	if($user==$row["username"] && $password==$row["password"])
	{
		$count=1;
		$_SESSION["candidateID"]=$row["candidateID"];
		$_SESSION["designation"]=$row["designation"];

	}
	
}


if($count==0)
	header("Location: userlogin_view.php");
else
{
	header("Location: home.php");
}
	
?> 