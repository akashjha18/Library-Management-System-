<?php
	require("functions.php");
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
		$query_run = mysqli_query($connection, 'SELECT book_name, author_id, cat_id, book_no, book_price FROM books');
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
	<title>LMS | Manage Books</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../bootstrap-4.4.1/css/bootstrap.min.css">
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/juqery_latest.js"></script>
  	<script type="text/javascript" src="../bootstrap-4.4.1/js/bootstrap.min.js"></script>
  	<script type="text/javascript">
  		function alertMsg(){
  			alert("Book added successfully...");
  			window.location.href = "admin_dashboard.php";
  		}
  	</script>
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
	<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd" aria-label="Admin management navigation">
		<div class="container-fluid">
		    <ul class="nav navbar-nav navbar-center">
		      <li class="nav-item">
		        <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
		      </li>
		      <li class="nav-item dropdown">
	        	<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">Books</a>
	        	<div class="dropdown-menu">
	        		<a class="dropdown-item" href="add_book.php">Add New Book</a>
	        		<div class="dropdown-divider"></div>
	        		<a class="dropdown-item" href="manage_book.php">Manage Books</a>
	        	</div>
		      </li>
		      <li class="nav-item dropdown">
	        	<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">Category</a>
	        	<div class="dropdown-menu">
	        		<a class="dropdown-item" href="add_cat.php">Add New Category</a>
	        		<div class="dropdown-divider"></div>
	        		<a class="dropdown-item" href="manage_cat.php">Manage Category</a>
	        	</div>
		      </li>
		      <li class="nav-item dropdown">
	        	<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">Authors</a>
	        	<div class="dropdown-menu">
	        		<a class="dropdown-item" href="add_author.php">Add New Author</a>
	        		<div class="dropdown-divider"></div>
	        		<a class="dropdown-item" href="manage_author.php">Manage Author</a>
	        	</div>
		      </li>
	          <li class="nav-item">
		        <a class="nav-link" href="issue_book.php">Issue Book</a>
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
		<h4 class="text-center mb-4">Manage Books</h4>
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="table-responsive">
					<table class="table table-bordered table-hover">
						<caption class="sr-only">Manage books catalog</caption>
						<thead>
							<tr>
								<th scope="col">Name</th>
								<th scope="col">Author</th>
								<th scope="col">Category</th>
								<th scope="col">ISBN No.</th>
								<th scope="col">Price</th>
								<th scope="col">Action</th>
							</tr>
						</thead>
						<tbody>
						<?php if (empty($rows)): ?>
							<tr><td colspan="6">No books found.</td></tr>
						<?php else: ?>
							<?php foreach ($rows as $row): ?>
							<tr>
								<td><?php echo $esc($row['book_name']); ?></td>
								<td><?php echo $esc($row['author_id']); ?></td>
								<td><?php echo $esc($row['cat_id']); ?></td>
								<td><?php echo $esc($row['book_no']); ?></td>
								<td><?php echo $esc($row['book_price']); ?></td>
								<td>
									<a class="btn btn-sm btn-outline-primary" href="edit_book.php?bn=<?php echo urlencode((string)$row['book_no']); ?>">Edit</a>
									<a class="btn btn-sm btn-outline-danger" href="delete_book.php?bn=<?php echo urlencode((string)$row['book_no']); ?>">Delete</a>
								</td>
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
