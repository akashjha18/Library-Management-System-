<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$host = getenv('DB_HOST') ?: 'localhost';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';
	$db_name = getenv('DB_NAME') ?: 'lms';

	$name = '';
	$email = '';
	$mobile = '';
	$address = '';

	$connection = mysqli_connect($host, $user, $pass, $db_name);
	if ($connection) {
		$stmt = mysqli_prepare($connection, 'SELECT name, email, mobile, address FROM users WHERE email = ? LIMIT 1');
		$session_email = (string)$_SESSION['email'];
		mysqli_stmt_bind_param($stmt, 's', $session_email);
		if (mysqli_stmt_execute($stmt)) {
			$result = mysqli_stmt_get_result($stmt);
			if ($result && ($row = mysqli_fetch_assoc($result))) {
				$name = (string)$row['name'];
				$email = (string)$row['email'];
				$mobile = (string)$row['mobile'];
				$address = (string)$row['address'];
			}
		}
		mysqli_stmt_close($stmt);
		mysqli_close($connection);
	}

	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Student Profile</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="bootstrap-4.4.1/js/bootstrap.min.js"></script>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Primary navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="user_dashboard.php">Library Management System (LMS)</a>
			</div>
			<span class="navbar-text text-white mr-3"><strong>Welcome: <?php echo $esc($_SESSION['name'] ?? ''); ?></strong></span>
			<span class="navbar-text text-white mr-3"><strong>Email: <?php echo $esc($_SESSION['email'] ?? ''); ?></strong></span>
		    <ul class="nav navbar-nav navbar-right">
		      <li class="nav-item dropdown">
	        	<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">My Profile</a>
	        	<div class="dropdown-menu">
	        		<a class="dropdown-item" href="view_profile.php">View Profile</a>
	        		<div class="dropdown-divider"></div>
	        		<a class="dropdown-item" href="edit_profile.php">Edit Profile</a>
	        		<div class="dropdown-divider"></div>
	        		<a class="dropdown-item" href="change_password.php">Change Password</a>
	        	</div>
		      </li>
		      <li class="nav-item">
		        <a class="nav-link" href="logout.php">Logout</a>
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
		<h4 class="text-center mb-4">Student Profile Detail</h4>
		<div class="row justify-content-center">
			<div class="col-md-4">
				<form>
					<div class="form-group">
						<label for="profile-name">Name:</label>
						<input type="text" id="profile-name" class="form-control" value="<?php echo $esc($name); ?>" disabled>
					</div>
					<div class="form-group">
						<label for="profile-email">Email:</label>
						<input type="email" id="profile-email" value="<?php echo $esc($email); ?>" class="form-control" disabled>
					</div>
					<div class="form-group">
						<label for="profile-mobile">Mobile:</label>
						<input type="tel" id="profile-mobile" value="<?php echo $esc($mobile); ?>" class="form-control" disabled>
					</div>
					<div class="form-group">
						<label for="profile-address">Address:</label>
						<input type="text" id="profile-address" value="<?php echo $esc($address); ?>" class="form-control" disabled>
					</div>
				</form>
			</div>
		</div>
	</main>
</body>
</html>
