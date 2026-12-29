<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$cat_id = isset($_GET['cid']) && ctype_digit((string)$_GET['cid']) ? (int)$_GET['cid'] : 0;
	if ($cat_id <= 0) {
		echo '<script type="text/javascript">alert("Invalid category ID.");window.location.href = "manage_cat.php";</script>';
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

	$stmt = mysqli_prepare($connection, 'DELETE FROM category WHERE cat_id = ?');
	mysqli_stmt_bind_param($stmt, 'i', $cat_id);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Category deleted successfully.");
	window.location.href = "manage_cat.php";
</script>
