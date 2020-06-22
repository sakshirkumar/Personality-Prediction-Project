<!DOCTYPE html>
<html>
<head>
	<title>Aptitude Test</title>
</head>
<body>

<?php
require_once "connectDB.php";

$sql="select * from aptitudetest";

$result =mysqli_query($conn,$sql);
	echo "<table border=’1’> <tr> <th> RollNo </th> <th>FirstName</th><th>LastName</th><th>Age</th></tr>";    // output data of each row    while($row = $result->fetch_assoc()) {        echo "<tr><td>".$row["rollno"]."</td><td>".$row["firstname"]." ".$row["lastname"]."</td><td>".$row["age"]." </tr>";    }    echo "</table>";} mysqli_close($con);
?>
<!-- <form action="" method="post">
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
	
</form>
</body>
</html> -->