<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="front.css">
	<title>Personality Test</title>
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
<h3>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp <u>Personality Test </u></h3> <br>
<?php
require_once "connectDB.php";

$sql="select * from personalitytest";

$result =mysqli_query($conn,$sql);
echo "<form action='checkPersonalityTest.php' method='post'> ";
$i=1;
while($row = $result->fetch_assoc()) 
	{
		echo"<label>".$row["question"]."</label><br><br>
				<ol type='A'>
					<li><input type='radio' value='".$row["opt1"]."' name='q".$i."'>".$row["opt1"]."</li>
					<li><input type='radio' value='".$row["opt2"]."' name='q".$i."'>".$row["opt2"]."</li>
					<li><input type='radio' value='".$row["opt3"]."' name='q".$i."'>".$row["opt3"]."</li>
					<li><input type='radio' value='".$row["opt4"]."' name='q".$i."'>".$row["opt4"]."</li>
					<li><input type='radio' value='".$row["opt5"]."' name='q".$i."'>".$row["opt5"]."</li>
				</ol>";
	$i++;
	}
	
?>
<button type="submit" class="btn btn-success">Submit</button>
</form>


<!-- <!DOCTYPE html>
<html>
<head>
	<title>Personality Test</title>
</head>
<body>

<form action="" method="post">
	<h1 align="center">Personality Test</h1>

	<label>1-I tend to be quite a relaxed person
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>2-I value the opinions of others
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>3-I tend to be the centre of attention quite often
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>4-Taking other people's feelings into consideration is important to me
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>5-I believe that rules are there to be followed
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>
	
<label>6-I am ambitious in all that I do </label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>7-I like to think of myself as being supportive and helpful
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>8-I believe that taking care of the details is very important
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>9-I can cope with high levels of stress easily
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

	<label>10-I adapt easily to change
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

<label>11-I don't tend to lose my temper easily
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

<label>12-Taking risks comes relatively easily to me
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

<label>13-I welcome feedback on my performance from others
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

<label>14-I find it easy to get my own point of view across to others
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>

<label>15-I love hearing people talk about themselves
	</label><br><br>
<ol type="A">
	<li><input type="radio" name="q1">
	<label>Strongly disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Disagree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Neither</label></li><br>
	<li><input type="radio" name="q1">
	<label>Agree</label></li><br>
	<li><input type="radio" name="q1">
	<label>Strongly agree</label></li><br><br> </ol>
	
</form>-->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>	
</body>
</html> 