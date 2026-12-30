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
		$sql = 'SELECT issued_books.book_name, issued_books.book_author, issued_books.book_no, users.name FROM issued_books LEFT JOIN users ON issued_books.student_id = users.id WHERE issued_books.status = 0';
		$query_run = mysqli_query($connection, $sql);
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
	<title>LMS | Not Returned Books</title>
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
		<h4 class="text-center mb-4">Not Returned Books Detail</h4>
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="table-responsive">
					<table class="table table-bordered text-center">
						<caption class="sr-only">Books not yet returned</caption>
						<thead>
							<tr>
								<th scope="col">Name</th>
								<th scope="col">Author</th>
								<th scope="col">Number</th>
								<th scope="col">Student Name</th>
							</tr>
						</thead>
						<tbody>
						<?php if (empty($rows)): ?>
							<tr><td colspan="4">All issued books have been returned.</td></tr>
						<?php else: ?>
							<?php foreach ($rows as $row): ?>
							<tr>
								<td><?php echo $esc($row['book_name']); ?></td>
								<td><?php echo $esc($row['book_author']); ?></td>
								<td><?php echo $esc($row['book_no']); ?></td>
								<td><?php echo $esc($row['name'] ?? ''); ?></td>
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
