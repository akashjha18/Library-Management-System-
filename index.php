<?php
	session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS — Member Login</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="bootstrap-4.4.1/js/bootstrap.min.js"></script>
	<style type="text/css">
		#main_content{
			padding: 50px;
			background-color: whitesmoke;
		}
		#side_bar{
			background-color: whitesmoke;
			padding: 50px;
			width: 300px;
			height: 450px;
		}
	</style>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Primary navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="index.php">Library Management System (LMS)</a>
			</div>
	
		    <ul class="nav navbar-nav navbar-right">
		      <li class="nav-item">
		        <a class="nav-link" href="admin/index.php">Admin Login</a>
		      </li>
		      <li class="nav-item">
		        <a class="nav-link" href="signup.php">Register</a>
		      </li>
		      <li class="nav-item">
		        <a class="nav-link active" href="index.php" aria-current="page">Login</a>
		      </li>
		    </ul>
		</div>
	</nav><br>
	<div class="container-fluid">
		<div class="alert alert-info mb-3" role="status">
			This is the Library Management System. The library opens at 8:00 AM and closes at 8:00 PM.
		</div>
	</div>
	<main class="container-fluid">
	<div class="row">
		<aside class="col-md-4" id="side_bar" aria-label="Library hours and facilities">
			<h5>Library Timing</h5>
			<ul>
				<li>Opening: 8:00 AM</li>
				<li>Closing: 8:00 PM</li>
				<li>(Sunday Off)</li>
			</ul>
			<h5>What We provide?</h5>
			<ul>
				<li>Full furniture</li>
				<li>Free Wi-Fi</li>
				<li>Newspapers</li>
				<li>Discussion Room</li>
				<li>RO Water</li>
				<li>Peaceful Environment</li>
			</ul>
		</aside>
		<section class="col-md-8" id="main_content" aria-labelledby="login-heading">
			<h3 class="text-center mb-4" id="login-heading"><u>User Login Form</u></h3>
			<form action="" method="post">
				<div class="form-group">
					<label for="email">Email ID:</label>
					<input type="email" id="email" name="email" class="form-control" autocomplete="email" required>
				</div>
				<div class="form-group">
					<label for="password">Password:</label>
					<input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
				</div>
				<button type="submit" name="login" class="btn btn-primary">Login</button> |
				<a href="signup.php">Not registered yet?</a>	
			</form>
			<?php 
				if(isset($_POST['login'])){
					$connection = mysqli_connect("localhost","root","");
					$db = mysqli_select_db($connection,"lms");
					$query = "select * from users where email = '$_POST[email]'";
					$query_run = mysqli_query($connection,$query);
					while ($row = mysqli_fetch_assoc($query_run)) {
						if($row['email'] == $_POST['email']){
							if($row['password'] == $_POST['password']){
								$_SESSION['name'] =  $row['name'];
								$_SESSION['email'] =  $row['email'];
								$_SESSION['id'] =  $row['id'];
								header("Location: user_dashboard.php");
								exit;
							}
							else{
								?>
								<br><br><p class="text-center"><span class="alert-danger" role="alert">Wrong Password !!</span></p>
								<?php
							}
						}
					}
				}
			?>
		</section>
	</div>
	</main>
</body>
</html>
