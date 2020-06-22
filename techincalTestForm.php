<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="front.css">
	<title>Technical Test Test</title>
</head>
<body>
<div class="topnav">
  <a href="#logout">Logout &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
  <a href="#user">Result &nbsp&nbsp&nbsp&nbsp</a>
  <a href="#admin">Test &nbsp&nbsp&nbsp&nbsp</a>

</div>
<div id="img-container">
	<div class="img">
	<img src="Capture3.png">
</div>

</div><br>
<br>
<h3>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp <u>Technical Test </u></h3> <br>
<?php
require_once "connectDB.php";
session_start();
$designation = $_SESSION["designation"];

$sql="SELECT * FROM technicaltest WHERE category = '$designation'";

$result =mysqli_query($conn,$sql);

?>
<?php
// $i=0;

// while($row = $result->fetch_assoc()) 
// {
// 	$i++;
// }
	// echo "<form action='checkAptitudeTest.php?numberOfque=".$i."' method='post'> ";
echo "<form action='checkTechnicalTest.php' method='post'> ";
$i=1;
while($row = $result->fetch_assoc()) 
	{
		echo"<label>".$row["question"]."</label><br><br>
				<ol type='A'>
					<li><input type='radio' value='".$row["opt1"]."' name='q".$i."'>".$row["opt1"]."</li>
					<li><input type='radio' value='".$row["opt2"]."' name='q".$i."'>".$row["opt2"]."</li>
					<li><input type='radio' value='".$row["opt3"]."' name='q".$i."'>".$row["opt3"]."</li>
					<li><input type='radio' value='".$row["opt4"]."' name='q".$i."'>".$row["opt4"]."</li>
				</ol>";
	$i++;
	}
	
	?>
<button type="submit" class="btn btn-success">Submit</button>
</form>	

<!-- 
<form action="" method="post">
	<h1 align="center">Aptitude Test</h1>
	<label>1.A man buys a scooter for Rs. 1400 and sells it at a loss of 15%. What is the selling price of the scooter?
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Rs 1090</label></li><br>
	<li><input type="radio" name="q1">
	<label>Rs 1130</label></li><br>
	<li><input type="radio" name="q1">
	<label>Rs 1240</label></li><br>
	<li><input type="radio" name="q1">
	<label>Rs 1190</label></li><br><br> </ol>

	<label>2.How many arrangements can be made out of the letters of the word 'ENGINEERING'?
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q2">
	<label>182000</label></li><br>
	<li><input type="radio" name="q2">
	<label>277200</label></li><br>
	<li><input type="radio" name="q2">
	<label>None of these</label></li><br>
	<li><input type="radio" name="q2">
	<label>924000</label></li><br><br></ol>

	<label>3.In a camp, there is a meal for 120 men or 200 children. If 150 children have taken the meal, how many men will be catered to with remaining meal?
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q3">
	<label>50</label></li><br>
	<li><input type="radio" name="q3">
	<label>30</label></li><br>
	<li><input type="radio" name="q3">
	<label>40</label></li><br>
	<li><input type="radio" name="q3">
	<label>10</label></li><br><br></ol>

	<label>4.An organization decided to raise Rs. 6Rs. 6 lakh by collecting equal contribution from each of its employees. If each of them had contributed Rs. 60Rs. 60 extra, the contribution would have been Rs. 6.24Rs. 6.24 lakh.How many employees are there in that organization?
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q4">
	<label>100</label></li><br>
	<li><input type="radio" name="q4">
	<label>300</label></li><br>
	<li><input type="radio" name="q4">
	<label>400</label></li><br>
	<li><input type="radio" name="q4">
	<label>200</label></li><br><br></ol>

	<label>5.The H.C.F. of two numbers is 5 and their L.C.M. is 150. If one of the numbers is 25, then the other is:
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q5">
	<label>2O</label></li><br>
	<li><input type="radio" name="q5">
	<label>28</label></li><br>
	<li><input type="radio" name="q5">
	<label>24</label></li><br>
	<li><input type="radio" name="q5">
	<label>30</label></li><br><br></ol>
	
</form>-->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>	
</body>
</html> 