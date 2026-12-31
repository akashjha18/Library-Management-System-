<?php
	require_once __DIR__ . '/includes/bootstrap.php';
	lms_session_start();
	lms_logout_silent();
	header('Location: index.php');
	exit;
?>
