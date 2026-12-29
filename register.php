<?php
	$host = getenv('DB_HOST') ?: 'localhost';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';
	$name = getenv('DB_NAME') ?: 'lms';

	$connection = mysqli_connect($host, $user, $pass, $name);
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$fullname = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$password = (string)($_POST['password'] ?? '');
	$mobile = trim($_POST['mobile'] ?? '');
	$address = trim($_POST['address'] ?? '');

	if ($fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || !ctype_digit($mobile) || $address === '') {
		mysqli_close($connection);
		http_response_code(400);
		echo '<script type="text/javascript">alert("Please provide valid registration details.");window.location.href = "signup.php";</script>';
		exit;
	}

	$stmt = mysqli_prepare($connection, 'INSERT INTO users (name, email, password, mobile, address) VALUES (?, ?, ?, ?, ?)');
	mysqli_stmt_bind_param($stmt, 'sssss', $fullname, $email, $password, $mobile, $address);
	$ok = mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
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
