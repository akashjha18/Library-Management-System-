<?php
	require_once __DIR__ . '/includes/bootstrap.php';
	lms_session_start();
	lms_require_user();
	lms_require_post_csrf();

	$old_password = (string)($_POST['old_password'] ?? '');
	$new_password = (string)($_POST['new_password'] ?? '');
	if ($old_password === '' || $new_password === '') {
		echo '<script type="text/javascript">alert("Both password fields are required.");window.location.href = "change_password.php";</script>';
		exit;
	}

	$connection = lms_db_connect();
	if (!$connection) {
		http_response_code(500);
		exit('Database connection failed.');
	}

	$user_id = (int)$_SESSION['id'];
	$current_password = null;
	$select = mysqli_prepare($connection, 'SELECT password FROM users WHERE id = ? LIMIT 1');
	if ($select) {
		mysqli_stmt_bind_param($select, 'i', $user_id);
		if (mysqli_stmt_execute($select)) {
			$result = mysqli_stmt_get_result($select);
			if ($result && ($row = mysqli_fetch_assoc($result))) {
				$current_password = (string)$row['password'];
			}
			if ($result) {
				mysqli_free_result($result);
			}
		}
		mysqli_stmt_close($select);
	}

	$needs_upgrade = false;
	if ($current_password !== null && lms_verify_password_compat($old_password, $current_password, $needs_upgrade)) {
		$stored_new = lms_password_column_supports_hash($connection, 'users')
			? lms_hash_password($new_password)
			: $new_password;
		$update = mysqli_prepare($connection, 'UPDATE users SET password = ? WHERE id = ?');
		if ($update) {
			mysqli_stmt_bind_param($update, 'si', $stored_new, $user_id);
			mysqli_stmt_execute($update);
			mysqli_stmt_close($update);
		}
		mysqli_close($connection);
		echo '<script type="text/javascript">alert("Updated successfully.");window.location.href = "user_dashboard.php";</script>';
		exit;
	}

	mysqli_close($connection);
	echo '<script type="text/javascript">alert("Wrong User Password.");window.location.href = "change_password.php";</script>';
	exit;
?>
