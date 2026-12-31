<?php
	require_once dirname(__DIR__) . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_admin();
	lms_require_post_csrf();

	$author_id = isset($_POST['aid']) && ctype_digit((string)$_POST['aid']) ? (int)$_POST['aid'] : 0;
	if ($author_id <= 0) {
		echo '<script type="text/javascript">alert("Invalid author ID.");window.location.href = "manage_author.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$stmt = mysqli_prepare($connection, 'DELETE FROM authors WHERE author_id = ?');
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'i', $author_id);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
	}
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Author deleted successfully.");
	window.location.href = "manage_author.php";
</script>
