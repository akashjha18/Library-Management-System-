<?php
	require("functions.php");
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	if (isset($_POST['add_book'])) {
		$book_name = trim($_POST['book_name'] ?? '');
		$author_id = (int)($_POST['book_author'] ?? 0);
		$cat_id = (int)($_POST['book_category'] ?? 0);
		$book_no = (int)($_POST['book_no'] ?? 0);
		$book_price = (int)($_POST['book_price'] ?? 0);

		if ($book_name !== '' && $author_id > 0 && $cat_id > 0 && $book_no > 0 && $book_price >= 0) {
			$host = getenv('DB_HOST') ?: 'localhost';
			$user = getenv('DB_USER') ?: 'root';
			$pass = getenv('DB_PASS') ?: '';
			$db_name = getenv('DB_NAME') ?: 'lms';
			$connection = mysqli_connect($host, $user, $pass, $db_name);
			if ($connection) {
				$stmt = mysqli_prepare($connection, 'INSERT INTO books (book_name, author_id, cat_id, book_no, book_price) VALUES (?, ?, ?, ?, ?)');
				mysqli_stmt_bind_param($stmt, 'siiii', $book_name, $author_id, $cat_id, $book_no, $book_price);
				mysqli_stmt_execute($stmt);
				mysqli_stmt_close($stmt);
				mysqli_close($connection);
				header('Location: manage_book.php');
				exit;
			}
		}
	}

	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Add New Book</title>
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
		      <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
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
	          <li class="nav-item"><a class="nav-link" href="issue_book.php">Issue Book</a></li>
		    </ul>
		</div>
	</nav><br>
	<div class="container-fluid">
		<div class="alert alert-info mb-3" role="status">
			This is the Library Management System. The library opens at 8:00 AM and closes at 8:00 PM.
		</div>
	</div>
	<main class="container-fluid">
		<h4 class="text-center mb-4">Add a New Book</h4>
		<div class="row justify-content-center">
			<div class="col-md-4">
				<form action="" method="post">
					<div class="form-group">
						<label for="book_name">Book Name:</label>
						<input type="text" id="book_name" name="book_name" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="book_author">Author ID:</label>
						<input type="number" id="book_author" name="book_author" class="form-control" min="1" required>
					</div>
					<div class="form-group">
						<label for="book_category">Category ID:</label>
						<input type="number" id="book_category" name="book_category" class="form-control" min="1" required>
					</div>
					<div class="form-group">
						<label for="book_no">Book Number:</label>
						<input type="number" id="book_no" name="book_no" class="form-control" min="1" required>
					</div>
					<div class="form-group">
						<label for="book_price">Book Price:</label>
						<input type="number" id="book_price" name="book_price" class="form-control" min="0" required>
					</div>
					<button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
				</form>
			</div>
		</div>
	</main>
</body>
</html>
