<?php

require_once "connectDB.php";

session_start();

$fname=$_POST["fname"];
$lname=$_POST["lname"];
$gender=$_POST["gender"];
$email=$_POST["eid"];
$phonenum=$_POST["num"];
$experience=$_POST["exp"];
$qualification=$_POST["qualification"];
$designation=$_POST["designation"];
$username=$_POST["username"];
$password=$_POST["password"];

$sql="INSERT INTO candidate(fname, lname, gender, emailID, phNumber, experience, qualification, designation,username,password) VALUES ('$fname','$lname','$gender','$email',$phonenum,'$experience','$qualification','$designation','$username','$password')";


if(mysqli_query($conn,$sql))
{
	
	$sql1 = "select max(candidateID) as candidateID from candidate";
	$res = mysqli_query($conn,$sql1);	
	while($row = $res->fetch_assoc()) 
	{
		$candidateID = $row["candidateID"];
	}

	$_SESSION["candidateID"]=$candidateID;
	$_SESSION["designation"]=$designation;


	//echo $_SESSION["candidateID"] ;

	header("Location: aptitudeTestform.php");
}
else
	echo"Error".mysqli_error($conn);
?>
