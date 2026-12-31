<?php
	require_once dirname(__DIR__) . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_admin();
	lms_require_post_csrf();

	$book_no = isset($_POST['bn']) && ctype_digit((string)$_POST['bn']) ? (int)$_POST['bn'] : 0;
	if ($book_no <= 0) {
		echo '<script type="text/javascript">alert("Invalid book number.");window.location.href = "manage_book.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$stmt = mysqli_prepare($connection, 'DELETE FROM books WHERE book_no = ?');
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'i', $book_no);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
	}
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Book deleted successfully.");
	window.location.href = "manage_book.php";
</script>
