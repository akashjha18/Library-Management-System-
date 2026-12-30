<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$bn = isset($_GET['bn']) && ctype_digit((string)$_GET['bn']) ? (int)$_GET['bn'] : 0;
	if ($bn <= 0) {
		header('Location: manage_book.php');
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

	if (isset($_POST['update'])) {
		$book_name = trim($_POST['book_name'] ?? '');
		$author_id = (int)($_POST['author_id'] ?? 0);
		$cat_id = (int)($_POST['cat_id'] ?? 0);
		$book_price = (int)($_POST['book_price'] ?? 0);
		if ($book_name !== '' && $author_id > 0 && $cat_id > 0 && $book_price >= 0) {
			$stmt = mysqli_prepare($connection, 'UPDATE books SET book_name = ?, author_id = ?, cat_id = ?, book_price = ? WHERE book_no = ?');
			mysqli_stmt_bind_param($stmt, 'siiii', $book_name, $author_id, $cat_id, $book_price, $bn);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		}
		mysqli_close($connection);
		header('Location: manage_book.php');
		exit;
	}

	$book_name = '';
	$book_no = $bn;
	$author_id = '';
	$cat_id = '';
	$book_price = '';

	$stmt = mysqli_prepare($connection, 'SELECT book_name, book_no, author_id, cat_id, book_price FROM books WHERE book_no = ? LIMIT 1');
	mysqli_stmt_bind_param($stmt, 'i', $bn);
	if (mysqli_stmt_execute($stmt)) {
		$result = mysqli_stmt_get_result($stmt);
		if ($result && ($row = mysqli_fetch_assoc($result))) {
			$book_name = (string)$row['book_name'];
			$book_no = (string)$row['book_no'];
			$author_id = (string)$row['author_id'];
			$cat_id = (string)$row['cat_id'];
			$book_price = (string)$row['book_price'];
		}
	}
	mysqli_stmt_close($stmt);
	mysqli_close($connection);

	$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LMS | Edit Book</title>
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
		<h4 class="text-center mb-4">Edit Book</h4>
		<div class="row justify-content-center">
			<div class="col-md-4">
				<form action="" method="post">
					<div class="form-group">
						<label for="book_no">Book Number:</label>
						<input type="text" id="book_no" name="book_no" value="<?php echo $esc($book_no); ?>" class="form-control" disabled>
					</div>
					<div class="form-group">
						<label for="book_name">Book Name:</label>
						<input type="text" id="book_name" name="book_name" value="<?php echo $esc($book_name); ?>" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="author_id">Author ID:</label>
						<input type="number" id="author_id" name="author_id" value="<?php echo $esc($author_id); ?>" class="form-control" min="1" required>
					</div>
					<div class="form-group">
						<label for="cat_id">Category ID:</label>
						<input type="number" id="cat_id" name="cat_id" value="<?php echo $esc($cat_id); ?>" class="form-control" min="1" required>
					</div>
					<div class="form-group">
						<label for="book_price">Book Price:</label>
						<input type="number" id="book_price" name="book_price" value="<?php echo $esc($book_price); ?>" class="form-control" min="0" required>
					</div>
					<button type="submit" name="update" class="btn btn-primary">Update Book</button>
				</form>
			</div>
		</div>
	</main>
</body>
</html>
