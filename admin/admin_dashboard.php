<?php
	require("functions.php");
	require_once dirname(__DIR__) . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_admin();
	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Admin Dashboard</title>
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
	<div class="row">
		<div class="col-md-3 mb-3">
			<div class="card bg-light">
				<div class="card-header">Registered Users</div>
				<div class="card-body">
					<p class="card-text">Total users: <?php echo get_user_count(); ?></p>
					<a class="btn btn-danger" href="Regusers.php" target="_blank" rel="noopener noreferrer">View Registered Users</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card bg-light">
				<div class="card-header">Total Books</div>
				<div class="card-body">
					<p class="card-text">Books available: <?php echo get_book_count(); ?></p>
					<a class="btn btn-success" href="Regbooks.php" target="_blank" rel="noopener noreferrer">View All Books</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card bg-light">
				<div class="card-header">Book Categories</div>
				<div class="card-body">
					<p class="card-text">Total categories: <?php echo get_category_count(); ?></p>
					<a class="btn btn-warning" href="Regcat.php" target="_blank" rel="noopener noreferrer">View Categories</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card bg-light">
				<div class="card-header">Authors</div>
				<div class="card-body">
					<p class="card-text">Total authors: <?php echo get_author_count(); ?></p>
					<a class="btn btn-primary" href="Regauthor.php" target="_blank" rel="noopener noreferrer">View Authors</a>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-3 mb-3">
			<div class="card bg-light">
				<div class="card-header">Books Issued</div>
				<div class="card-body">
					<p class="card-text">Total issued: <?php echo get_issue_book_count(); ?></p>
					<a class="btn btn-success" href="view_issued_book.php" target="_blank" rel="noopener noreferrer">View Issued Books</a>
				</div>
			</div>
		</div>
	</div>
	</main>
</body>
</html>
