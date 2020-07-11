<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/front.css">
	<title>Aptitude Test</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="logout.php"><box-icon name='log-in'></box-icon>Logout&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
      </li>


       <li class="nav-item active">
        <a class="nav-link"  href="#"><box-icon name='log-in'></box-icon>Result&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
      </li>

      <li class="nav-item active">
        <a class="nav-link"  href="#"><box-icon name='log-in'></box-icon>Test&nbsp&nbsp&nbsp</a>
      </li>
     
      
    </ul>
    
  </div>
</nav>

<div id="img-container">
	<div class="img">
		<img src="pptcva.png">
	</div>
</div>

<div class="container" id="aptitudeTestForm">

<h3 class="text-center">Aptitude Test</h3>
<?php

require_once "connectDB.php";

$sql="select * from aptitudetest";

$result =mysqli_query($conn,$sql);

?>
<?php
// $i=0;

// while($row = $result->fetch_assoc()) 
// {
// 	$i++;
// }
	// echo "<form action='checkAptitudeTest.php?numberOfque=".$i."' method='post'> ";
echo "<form action='checkAptitudeTest.php' method='post'> ";
$i=1;
while($row = $result->fetch_assoc()) 
	{
		echo"<label>".$row["AptitudeTestID"].". ".$row["question"]."</label><br><br>
				<ol>
					<li><input type='radio' value='".$row["opt1"]."' name='q".$i."'>  ".$row["opt1"]."</li>
					<li><input type='radio' value='".$row["opt2"]."' name='q".$i."'>  ".$row["opt2"]."</li>
					<li><input type='radio' value='".$row["opt3"]."' name='q".$i."'>  ".$row["opt3"]."</li>
					<li><input type='radio' value='".$row["opt4"]."' name='q".$i."'>  ".$row["opt4"]."</li>
				</ol>";
	$i++;
	}
	
	?>
<button type="submit" id="aptitudeBtn" class="btn btn-success">Submit</button>
</form>	

</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>	
</body>
</html> 
