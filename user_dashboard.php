<?php
	session_start();
	if (!isset($_SESSION['id'])) {
		header('Location: index.php');
		exit;
	}

	function get_user_issue_book_count(){
		$host = getenv('DB_HOST') ?: 'localhost';
		$user = getenv('DB_USER') ?: 'root';
		$pass = getenv('DB_PASS') ?: '';
		$name = getenv('DB_NAME') ?: 'lms';

		$connection = mysqli_connect($host, $user, $pass, $name);
		if (!$connection) {
			return 0;
		}
		$user_issue_book_count = 0;
		$stmt = mysqli_prepare($connection, 'SELECT COUNT(*) AS total FROM issued_books WHERE student_id = ?');
		$student_id = (int)$_SESSION['id'];
		mysqli_stmt_bind_param($stmt, 'i', $student_id);
		if (mysqli_stmt_execute($stmt)) {
			$result = mysqli_stmt_get_result($stmt);
			if ($result && ($row = mysqli_fetch_assoc($result))) {
				$user_issue_book_count = (int)$row['total'];
			}
		}
		mysqli_stmt_close($stmt);
		mysqli_close($connection);
		return $user_issue_book_count;
	}

	$safe_name = htmlspecialchars((string)($_SESSION['name'] ?? ''), ENT_QUOTES, 'UTF-8');
	$safe_email = htmlspecialchars((string)($_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Member Dashboard</title>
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
			<span class="navbar-text text-white mr-3"><strong>Welcome: <?php echo $safe_name; ?></strong></span>
			<span class="navbar-text text-white mr-3"><strong>Email: <?php echo $safe_email; ?></strong></span>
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
		<div class="row">
			<div class="col-md-3" style="margin: 25px">
				<div class="card bg-light" style="width: 300px">
					<div class="card-header">Book Issued</div>
					<div class="card-body">
						<p class="card-text">No of books issued: <?php echo get_user_issue_book_count(); ?></p>
						<a class="btn btn-success" href="view_issued_book.php">View Issued Books</a>
					</div>
				</div>
			</div>
		</div>
	</main>
</body>
</html>
