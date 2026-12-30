<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$aid = isset($_GET['aid']) && ctype_digit((string)$_GET['aid']) ? (int)$_GET['aid'] : 0;
	if ($aid <= 0) {
		header('Location: manage_author.php');
		exit;
	}

	$host = getenv('DB_HOST') ?: 'localhost';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';
	$db_name = getenv('DB_NAME') ?: 'lms';

	$connection = mysqli_connect($host, $user, $pass, $db_name);
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	if (isset($_POST['update_author'])) {
		$author_name = trim($_POST['author_name'] ?? '');
		if ($author_name !== '') {
			$stmt = mysqli_prepare($connection, 'UPDATE authors SET author_name = ? WHERE author_id = ?');
			mysqli_stmt_bind_param($stmt, 'si', $author_name, $aid);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		mysqli_close($connection);
		header('Location: manage_author.php');
		exit;
	}

	$author_name = '';
	$stmt = mysqli_prepare($connection, 'SELECT author_name FROM authors WHERE author_id = ? LIMIT 1');
	mysqli_stmt_bind_param($stmt, 'i', $aid);
	if (mysqli_stmt_execute($stmt)) {
		$result = mysqli_stmt_get_result($stmt);
		if ($result && ($row = mysqli_fetch_assoc($result))) {
			$author_name = (string)$row['author_name'];
		}
	}
	mysqli_stmt_close($stmt);
	mysqli_close($connection);

	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Edit Author</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Primary navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="admin_dashboard.php">Library Management System (LMS)</a>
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
		        <a class="nav-link" href="../logout.php">Logout</a>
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
		<h4 class="text-center mb-4">Edit Author</h4>
		<div class="row justify-content-center">
			<div class="col-md-4">
				<form action="" method="post">
					<div class="form-group">
						<label for="author_name">Author Name:</label>
						<input type="text" id="author_name" class="form-control" name="author_name" value="<?php echo $esc($author_name); ?>" required>
					</div>
					<button type="submit" name="update_author" class="btn btn-primary">Update Author</button>
				</form>
			</div>
		</div>
	</main>
</body>
</html>
