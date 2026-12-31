<?php
	require_once dirname(__DIR__) . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_admin();
	lms_require_post_csrf();

	$cat_id = isset($_POST['cid']) && ctype_digit((string)$_POST['cid']) ? (int)$_POST['cid'] : 0;
	if ($cat_id <= 0) {
		echo '<script type="text/javascript">alert("Invalid category ID.");window.location.href = "manage_cat.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$stmt = mysqli_prepare($connection, 'DELETE FROM category WHERE cat_id = ?');
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'i', $cat_id);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
	}
	mysqli_close($connection);
?>
<script type="text/javascript">
	alert("Category deleted successfully.");
	window.location.href = "manage_cat.php";
</script>
