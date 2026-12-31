<?php
	require_once dirname(__DIR__) . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_admin();
	lms_require_post_csrf();

	$name = trim((string)($_POST['name'] ?? ''));
	$email = trim((string)($_POST['email'] ?? ''));
	$mobile = trim((string)($_POST['mobile'] ?? ''));

	if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !lms_is_valid_phone($mobile)) {
		echo '<script type="text/javascript">alert("Please provide valid admin profile details.");window.location.href = "edit_profile.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$current_email = (string)$_SESSION['email'];
	$stmt = mysqli_prepare($connection, 'UPDATE admins SET name = ?, email = ?, mobile = ? WHERE email = ?');
	$ok = false;
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $mobile, $current_email);
		$ok = mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
	}
	mysqli_close($connection);

	if ($ok) {
		$_SESSION['name'] = $name;
		$_SESSION['email'] = $email;
	}
?>
<script type="text/javascript">
	alert("<?php echo $ok ? 'Updated successfully.' : 'Update failed. Please try again.'; ?>");
	window.location.href = "admin_dashboard.php";
</script>
