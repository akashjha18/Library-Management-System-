<?php
	require_once __DIR__ . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_user();
	lms_require_post_csrf();

	$name = trim((string)($_POST['name'] ?? ''));
	$email = trim((string)($_POST['email'] ?? ''));
	$mobile = trim((string)($_POST['mobile'] ?? ''));
	$address = trim((string)($_POST['address'] ?? ''));

	if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !lms_is_valid_phone($mobile) || $address === '') {
		echo '<script type="text/javascript">alert("Please provide valid profile details.");window.location.href = "edit_profile.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$user_id = (int)$_SESSION['id'];
	$stmt = mysqli_prepare($connection, 'UPDATE users SET name = ?, email = ?, mobile = ?, address = ? WHERE id = ?');
	$ok = false;
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'ssssi', $name, $email, $mobile, $address, $user_id);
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
	window.location.href = "user_dashboard.php";
</script>
