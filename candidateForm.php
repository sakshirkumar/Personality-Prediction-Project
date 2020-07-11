<!DOCTYPE html>
<html>
<head>
	<title>Candidate Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link href='https://unpkg.com/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" type="text/css" href="./css/front.css">
</head>
<body>

<!-- <div class="topnav">
  <a href="userlogin.html">User Login</a>
  <a href="#admin">Admin Login</a>
</div> -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="userlogin.html"><box-icon name='log-in'></box-icon>Candidate</a>
      </li>


       <li class="nav-item active">
        <a class="nav-link" id="admin-nav" href="userlogin.html"><box-icon name='log-in'></box-icon>Admin</a>
      </li>
     
      
    </ul>
    
  </div>
</nav>

<div id="img-container">
	<div class="img">
		<img src="pptcva.png">
	</div>
</div>

<div class="container" id="candidateForm">

	<form action="insertCandidate.php" method="post">
			<h3 class="text-center"><u>Registration Form</u></h3>

			<div class="row">
				<div class="form-group col-md-6">
					<label>First Name: </label>
					<input type="text" name="fname" required placeholder="" id="fname">
				</div>
				<div class="form-group col-md-6">
					<label>Last Name:</label>
					<input type="text" name="lname" required placeholder="" id="lname">
				</div>
			</div>

			<div class="row">
			<div class="form-group">
				<label>Gender:</label>
				<input type="radio" name="gender" value="M" id="male">
				<label for="male">Male</label>
				<input type="radio" name="gender" value="F" id="female">
				<label for="female">Female</label>
			</div>
			</div>

			<div class="row">
				<div class="form-group col-md-6">
					<label>Email:</label>
					<input type="email" name="eid" id="eid" placeholder="Enter Your Email ID">
				</div>

				<div class="form-group col-md-6">
					<label>Phone:</label>
					<input type="number" name="num" id="num" placeholder="Your Number">
				</div>
			</div>

			<div class="row">
			<div class="form-group col-md-6">
				<label>Experience: </label>
					<select id="experience" name="exp">
					  <option>---select---</option> 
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
	

				<div class="form-group col-md-6">
					<label>Qualification: </label>
					<input type="text" name="qualification" size="50" id="qualification">
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-8">
					<label>Designation: </label>
						<select id="designation" name="designation" id="designation">
						  <option value="">---select---</option>
						  <option value="developer">Developer</option>
						  <option value="Digital Marketing">Digital Marketing</option>
						  <option value="Software Testing">Software Testing</option>
						</select>
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-6">
					<label>Username: </label>
					<input type="text" name="username" size="40" id="username">
				</div>

				<div class="form-group col-md-6">
					<label>Password:</label>
					<input type="password" name="password" size="30" id="password">
				</div>
			</div>
<!-- <input type="reset" value="reset"> -->

			<button id="candidateBtn" type="submit" class="btn btn-success">Submit
				</button>
			<a class="btn btn-primary" href="userlogin_view.php">Sign In</a>

			
</form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
<script src="./js/app.js" type="text/javascript"></script>

</body>
</html>