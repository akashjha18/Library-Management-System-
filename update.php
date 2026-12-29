<?php
	session_start();
	if (!isset($_SESSION['id'])) {
		header('Location: index.php');
		exit;
	}

	$host = getenv('DB_HOST') ?: 'localhost';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';
	$db_name = getenv('DB_NAME') ?: 'lms';

	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$mobile = trim($_POST['mobile'] ?? '');
	$address = trim($_POST['address'] ?? '');

	if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !ctype_digit($mobile) || $address === '') {
		echo '<script type="text/javascript">alert("Please provide valid profile details.");window.location.href = "edit_profile.php";</script>';
		exit;
	}

	$connection = mysqli_connect($host, $user, $pass, $db_name);
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$user_id = (int)$_SESSION['id'];
	$stmt = mysqli_prepare($connection, 'UPDATE users SET name = ?, email = ?, mobile = ?, address = ? WHERE id = ?');
	mysqli_stmt_bind_param($stmt, 'ssssi', $name, $email, $mobile, $address, $user_id);
	$ok = mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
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
