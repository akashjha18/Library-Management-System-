<?php
	require_once __DIR__ . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_post_csrf();

	$fullname = trim((string)($_POST['name'] ?? ''));
	$email = trim((string)($_POST['email'] ?? ''));
	$password = (string)($_POST['password'] ?? '');
	$mobile = trim((string)($_POST['mobile'] ?? ''));
	$address = trim((string)($_POST['address'] ?? ''));

	if ($fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || !lms_is_valid_phone($mobile) || $address === '') {
		http_response_code(400);
		echo '<script type="text/javascript">alert("Please provide valid registration details.");window.location.href = "signup.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$stored_password = lms_password_column_supports_hash($connection, 'users')
		? lms_hash_password($password)
		: $password;
	if ($stored_password === $password) {
		error_log('LMS registration stored plaintext password: widen users.password to VARCHAR(255).');
	}

	$stmt = mysqli_prepare($connection, 'INSERT INTO users (name, email, password, mobile, address) VALUES (?, ?, ?, ?, ?)');
	$ok = false;
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'sssss', $fullname, $email, $stored_password, $mobile, $address);
		$ok = mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
	}
	mysqli_close($connection);

	if (!$ok) {
		http_response_code(500);
		echo '<script type="text/javascript">alert("Registration could not be completed. Please try again.");window.location.href = "signup.php";</script>';
		exit;
	}
?>
<script type="text/javascript">
	alert("Registration successful. You may log in now.");
	window.location.href = "index.php";
</script>
