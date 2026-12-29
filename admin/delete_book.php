<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$book_no = isset($_GET['bn']) && ctype_digit((string)$_GET['bn']) ? (int)$_GET['bn'] : 0;
	if ($book_no <= 0) {
		echo '<script type="text/javascript">alert("Invalid book number.");window.location.href = "manage_book.php";</script>';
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

	$stmt = mysqli_prepare($connection, 'DELETE FROM books WHERE book_no = ?');
	mysqli_stmt_bind_param($stmt, 'i', $book_no);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Book deleted successfully.");
	window.location.href = "manage_book.php";
</script>
