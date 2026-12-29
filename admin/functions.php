<?php
	function lms_table_count($table){
		$allowed = array('authors', 'users', 'books', 'issued_books', 'category');
		if (!in_array($table, $allowed, true)) {
			return 0;
		}
		$host = getenv('DB_HOST') ?: 'localhost';
		$user = getenv('DB_USER') ?: 'root';
		$pass = getenv('DB_PASS') ?: '';
		$name = getenv('DB_NAME') ?: 'lms';

		$connection = mysqli_connect($host, $user, $pass, $name);
		if (!$connection) {
			return 0;
		}
		$count = 0;
		$query_run = mysqli_query($connection, "SELECT COUNT(*) AS total FROM `$table`");
		if ($query_run && ($row = mysqli_fetch_assoc($query_run))) {
			$count = (int)$row['total'];
		}
		if ($query_run) {
			mysqli_free_result($query_run);
		}
		mysqli_close($connection);
		return $count;
	}

	function get_author_count(){
		return lms_table_count('authors');
	}

	function get_user_count(){
		return lms_table_count('users');
	}

	function get_book_count(){
		return lms_table_count('books');
	}

	function get_issue_book_count(){
		return lms_table_count('issued_books');
	}

	function get_category_count(){
		return lms_table_count('category');
	}
?>
