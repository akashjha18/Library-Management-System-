<?php
	session_start();
	if (!isset($_SESSION['email'])) {
		header('Location: index.php');
		exit;
	}

	$old_password = (string)($_POST['old_password'] ?? '');
	$new_password = (string)($_POST['new_password'] ?? '');
	if ($old_password === '' || $new_password === '') {
		echo '<script type="text/javascript">alert("Both password fields are required.");window.location.href = "change_password.php";</script>';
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

	$session_email = (string)$_SESSION['email'];
	$current_password = null;
	$select = mysqli_prepare($connection, 'SELECT password FROM admins WHERE email = ? LIMIT 1');
	mysqli_stmt_bind_param($select, 's', $session_email);
	if (mysqli_stmt_execute($select)) {
		$result = mysqli_stmt_get_result($select);
		if ($result && ($row = mysqli_fetch_assoc($result))) {
			$current_password = (string)$row['password'];
		}
	}
	mysqli_stmt_close($select);

	if ($current_password !== null && hash_equals($current_password, $old_password)) {
		$update = mysqli_prepare($connection, 'UPDATE admins SET password = ? WHERE email = ?');
		mysqli_stmt_bind_param($update, 'ss', $new_password, $session_email);
		mysqli_stmt_execute($update);
		mysqli_stmt_close($update);
		mysqli_close($connection);
		echo '<script type="text/javascript">alert("Updated successfully.");window.location.href = "admin_dashboard.php";</script>';
		exit;
	}

	mysqli_close($connection);
	echo '<script type="text/javascript">alert("Wrong Admin Password.");window.location.href = "change_password.php";</script>';
	exit;
?>
