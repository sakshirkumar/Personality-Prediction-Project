<?php 
session_start();
session_destroy();

?>

<!DOCTYPE html>
<html>
<head>
	<title>INDEX</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="css/front.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
     <!--  <li class="nav-item active">
        <a class="nav-link" href="userlogin.html"><box-icon name='log-in'></box-icon>User</a>
      </li> -->


       <li class="nav-item active">
        <a class="nav-link" id="admin-nav" href="adminLogin.html"><box-icon name='log-in'></box-icon>Admin</a>
      </li>
     
      
    </ul>
    
  </div>
</nav>

<div id="img-container">
	<div class="img">
		<img src="pptcva.png">
	</div>
</div>

<div class="container" id="userLogin">
<form action="userLogin.php" method="post">
<div class="login">
	<!-- <h1 class="text-center">Candidate Login</h1><br> -->
	<!-- <hr> -->
	<div class="form-group" >
		<!-- <label>Username</label> -->
		<input type="text" name="user" placeholder="Username" id="user">
	</div>
	<div class="form-group">
		<!-- <label>Password</label> -->
		<input type="Password" name="password" placeholder="Password" id="password">
	</div>
	
		<button id="userloginBtn" type="submit" class="btn btn-info">Login</button>

	<div class="form-group" id="sign">
		<label style="font-size: 18px" >Not a member?</label>
		<!-- <p>Not a member???</p>  -->
		<a href="candidateForm.php">Sign Up</a>
	</div>
	
</div>
</form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
</body>
</html>