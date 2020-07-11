<?php
require_once "connectDB.php";

session_start();
$q1=$_POST["q1"];
$q2=$_POST["q2"];
$q3=$_POST["q3"];
$q4=$_POST["q4"];
$q5=$_POST["q5"];
$q6=$_POST["q6"];
$q7=$_POST["q7"];
$q8=$_POST["q8"];
$q9=$_POST["q9"];
$q10=$_POST["q10"];

$sql = "Select answer from personalitytest";

$res = mysqli_query($conn, $sql);
$marks=0;
// $i=1;
while ($row = $res->fetch_assoc()) 
{
	if($row["answer"]==$q1)
	{
		$marks++;
	}
	else if($row["answer"]==$q2)
	{
		$marks++;
	}
	else if($row["answer"]==$q3)
	{
		$marks++;
	}
	else if($row["answer"]==$q4)
	{
		$marks++;
	}
	else if($row["answer"]==$q5)
	{
		$marks++;
	}
	else if($row["answer"]==$q6)
	{
		$marks++;
	}
	else if($row["answer"]==$q7)
	{
		$marks++;
	}
	else if($row["answer"]==$q8)
	{
		$marks++;
	}
	else if($row["answer"]==$q9)
	{
		$marks++;
	}
	else if($row["answer"]==$q10)
	{
		$marks++;
	}
}

// echo"<h1>You scored ".$marks." & candidateID is ".$_SESSION["candidateID"]."</h1>";

$candidateID = $_SESSION["candidateID"];

$sql = "update candidatetest
		set personalityMarks =  $marks
		where candidateID = $candidateID";

if(mysqli_query($conn,$sql))
{
	//echo"Successfulllyyyyy!!!!";
	 header("Location: techincalTestForm.php");
	}
	else{
	echo"Error".mysqli_error($conn);
	}

?>