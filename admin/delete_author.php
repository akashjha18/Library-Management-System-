<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$author_id = isset($_GET['aid']) && ctype_digit((string)$_GET['aid']) ? (int)$_GET['aid'] : 0;
	if ($author_id <= 0) {
		echo '<script type="text/javascript">alert("Invalid author ID.");window.location.href = "manage_author.php";</script>';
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

	$stmt = mysqli_prepare($connection, 'DELETE FROM authors WHERE author_id = ?');
	mysqli_stmt_bind_param($stmt, 'i', $author_id);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Author deleted successfully.");
	window.location.href = "manage_author.php";
</script>
