<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/front.css">
	<title></title>
</head>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#"><box-icon name='log-in'></box-icon>Test&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
      </li>


       <li class="nav-item active">
        <a class="nav-link"  href="#"><box-icon name='log-in'></box-icon>Result&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
      </li>

      <li class="nav-item active">
        <a class="nav-link"  href="logout.php"><box-icon name='log-in'></box-icon>Logout&nbsp&nbsp&nbsp</a>
      </li>
     
      
    </ul>
    
  </div>
</nav>

<div id="img-container">
	<div class="img">
		<img src="pptcva.png">
	</div>
</div>
<br>

<div class="result">
<h1 class="text-center"><font color=white>Result</font></h1>
</div>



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

$designation = $_SESSION['designation'];
$sql = "Select answer from technicaltest where category = '$designation'";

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

//echo"<h1>You scored ".$marks." & candidateID is ".$_SESSION["candidateID"]."</h1>";

$candidateID = $_SESSION["candidateID"];

$sql = "update candidatetest
		set TechnicalMarks =  $marks
		where candidateID = $candidateID";

if(mysqli_query($conn,$sql))
{
	echo"<h3><font color=white>Good Luck!!</font></h3>";
	$sql="SELECT candidateID,aptitudeMarks,personalityMarks,TechnicalMarks FROM candidatetest WHERE candidateID=$candidateID";

	$res = mysqli_query($conn, $sql);
	$totalMarks = 0;
	while ($row = $res->fetch_assoc()) 
	{
		$totalMarks = $totalMarks + $row["aptitudeMarks"] + $row["personalityMarks"] + $row["TechnicalMarks"];
		if($totalMarks>=25)
		{
			if($row["aptitudeMarks"]>=8 && $row["personalityMarks"]>=8 && $row["TechnicalMarks"]>=8 )
			{
				$sql2 = "update candidatetest 
						set totalMarks =  $totalMarks,
						clear = 'Yes'
						where candidateID = $candidateID";
				if(mysqli_query($conn,$sql2))
				{
					echo "<h1><font color=white>Cleared</font></h1>";
				}
				else
					echo"Error".mysqli_error($conn);
			}

		}
		else
		{
			$sql2 = "update candidatetest set totalMarks =  $totalMarks where candidateID = $candidateID";
			if(mysqli_query($conn,$sql2))
				{
					echo "<h3><font color=white>Not Cleared</font></h3>";
				}
			else
				echo"Error".mysqli_error($conn);
		}
	}

	// header("Location: techincalTestForm.php");
	}
	else{
	echo"Error".mysqli_error($conn);
	}

?>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>	
</body>
</html>
