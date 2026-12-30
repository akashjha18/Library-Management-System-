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

	$rows = array();
	$connection = mysqli_connect($host, $user, $pass, $db_name);
	if ($connection) {
		$query_run = mysqli_query($connection, 'SELECT name, email, mobile, address FROM users');
		if ($query_run) {
			while ($row = mysqli_fetch_assoc($query_run)) {
				$rows[] = $row;
			}
			mysqli_free_result($query_run);
		}
		mysqli_close($connection);
	}

	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Registered Users</title>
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
		<h4 class="text-center mb-4">Registered Users Detail</h4>
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="table-responsive">
					<table class="table table-bordered text-center">
						<caption class="sr-only">Registered library members</caption>
						<thead>
							<tr>
								<th scope="col">Name</th>
								<th scope="col">Email</th>
								<th scope="col">Mobile</th>
								<th scope="col">Address</th>
							</tr>
						</thead>
						<tbody>
						<?php if (empty($rows)): ?>
							<tr><td colspan="4">No registered users found.</td></tr>
						<?php else: ?>
							<?php foreach ($rows as $row): ?>
							<tr>
								<td><?php echo $esc($row['name']); ?></td>
								<td><?php echo $esc($row['email']); ?></td>
								<td><?php echo $esc($row['mobile']); ?></td>
								<td><?php echo $esc($row['address']); ?></td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</main>
</body>
</html>
