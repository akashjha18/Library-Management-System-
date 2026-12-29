<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$mobile = trim($_POST['mobile'] ?? '');

	if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !ctype_digit($mobile)) {
		echo '<script type="text/javascript">alert("Please provide valid admin profile details.");window.location.href = "edit_profile.php";</script>';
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

	$current_email = (string)$_SESSION['email'];
	$stmt = mysqli_prepare($connection, 'UPDATE admins SET name = ?, email = ?, mobile = ? WHERE email = ?');
	mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $mobile, $current_email);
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
	window.location.href = "admin_dashboard.php";
</script>
