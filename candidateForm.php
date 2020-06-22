<!DOCTYPE html>
<html>
<head>
	<title>Candidate Form</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/front.css">
</head>
<body>

<div class="topnav">
  <a href="userlogin.html">User Login</a>
  <a href="#admin">Admin Login</a>
</div>

<div id="img-container">
	<div class="img">
		<img src="Capture3.png">
	</div>
</div>

<div class="container" id="candidateForm">

	<form action="insertCandidate.php" method="post">
			<h3 class="text-center">Registration Form</h3>

			<div class="form-group">
				<label>First Name: </label>
				<input type="text" name="fname" size="11" required placeholder="Enter Your First Name" id="fname">
			</div>
			<div class="form-group">
				<label>Last Name:</label>
				<input type="text" name="lname" size="11" required placeholder="Enter Your Last Name" id="lname">
			</div>
			<div class="form-group">
				<label>Gender:</label>
				<input type="radio" name="gender" value="M" id="male">
				<label for="male">Male</label>
				<input type="radio" name="gender" value="F" id="female">
				<label for="female">Female</label>
			</div>

			<div class="form-group">
				<label>Email:</label>
				<input type="email" name="eid" id="eid" placeholder="Enter Your Email ID">
			</div>

			<div class="form-group">
				<label>Phone:</label>
				<input type="Phone-Number" name="num" id="num" placeholder="Your Number">
			</div>
			<div class="form-group">
				<label>Experience: </label>
					<select id="experience" name="exp">
					  <option>Select an Option</option> 
					  <option value="0">0 </option>
					  <option value="1">1 Year</option>
					  <option value="2">2 Years </option>
					  <option value="3">3 Years</option>
					  <option value="4">4 Years</option>
					  <option value="5">5 Years</option>
					  <option value="6">6 Years</option>
					  <option value="7">7 Years</option>
					  <option value="8">8 Years</option>
					  <option value="9">9 Years</option>
					  <option value="10">10 Years</option>
					  <option value="11">11 Years</option>
					  <option value="12">12 Years</option>
					</select>
				</div>
			<div class="form-group">
				<label>Qualification: </label>
				<input type="text" name="qualification" size="50" id="qualification">
			</div>
			<div class="form-group">
				<label>Designation: </label>
					<select id="designation" name="designation" id="designation">
					  <option value="">Select an Option</option>
					  <option value="developer">Developer</option>
					  <option value="digital marketing">Digital Marketing</option>
					  <option value="software testing">Software Testing</option>
					</select>
			</div>

			<div class="form-group">
				<label>Username: </label>
				<input type="text" name="username" size="40" id="username">
			</div>

			<div class="form-group">
				<label>Password:</label>
				<input type="Password" name="password" size="30" id="password">
			</div>
			<a href="userlogin.html">Sign In</a>
			<button id="candidateBtn" type="submit" class="btn btn-success">Submit
				</button>
				
</form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
</body>
</html>