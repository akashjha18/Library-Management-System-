<?php
/**
 * Shared bootstrap helpers for Library Management System (LMS):
 * - Environment-driven MySQL/MariaDB connection with local XAMPP defaults
 * - Hardened session lifecycle with role separation & idle expiration
 * - Backward-compatible password hashing (bcrypt/argon2 + lazy plaintext upgrade)
 * - CSRF token generation & constant-time verification
 * - HTML escaping & flexible phone validation
 */

if (!defined('LMS_BOOTSTRAP_LOADED')) {
	define('LMS_BOOTSTRAP_LOADED', true);

	function lms_is_https(): bool {
		if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
			return true;
		}
		if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
			return true;
		}
		return false;
	}

	function lms_session_idle_seconds(): int {
		$raw = getenv('LMS_SESSION_IDLE_SECONDS');
		if ($raw !== false && ctype_digit((string)$raw) && (int)$raw >= 60) {
			return (int)$raw;
		}
		return 1800; // 30 minutes default
	}

	function lms_session_start(): void {
		if (session_status() === PHP_SESSION_NONE) {
			if (!headers_sent()) {
				ini_set('session.use_strict_mode', '1');
				ini_set('session.cookie_httponly', '1');
				session_set_cookie_params(array(
					'lifetime' => 0,
					'path' => '/',
					'domain' => '',
					'secure' => lms_is_https(),
					'httponly' => true,
					'samesite' => 'Lax',
				));
			}
			session_start();
		}

		$now = time();
		$idle = lms_session_idle_seconds();
		if (isset($_SESSION['last_activity']) && ($now - (int)$_SESSION['last_activity']) > $idle) {
			lms_logout_silent();
			if (session_status() === PHP_SESSION_NONE) {
				session_start();
			}
		}
		$_SESSION['last_activity'] = $now;
	}

	function lms_logout_silent(): void {
		$_SESSION = array();
		if (!headers_sent() && ini_get('session.use_cookies')) {
			$params = session_get_cookie_params();
			setcookie(
				session_name(),
				'',
				array(
					'expires' => time() - 42000,
					'path' => $params['path'],
					'domain' => $params['domain'],
					'secure' => $params['secure'],
					'httponly' => $params['httponly'],
					'samesite' => $params['samesite'] ?? 'Lax',
				)
			);
		}
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_destroy();
		}
	}

	function lms_db_connect(): ?mysqli {
		$raw_host = getenv('DB_HOST') ?: 'localhost';
		$user = getenv('DB_USER') ?: 'root';
		$pass = getenv('DB_PASS');
		if ($pass === false) {
			$pass = '';
		}
		$db_name = getenv('DB_NAME') ?: 'lms';
		$port = 3306;
		$env_port = getenv('DB_PORT');
		if ($env_port !== false && ctype_digit((string)$env_port)) {
			$port = (int)$env_port;
		}

		$host = $raw_host;
		if (strpos($raw_host, ':') !== false && substr_count($raw_host, ':') === 1) {
			list($h, $p) = explode(':', $raw_host, 2);
			if ($h !== '' && ctype_digit($p)) {
				$host = $h;
				$port = (int)$p;
			}
		}

		mysqli_report(MYSQLI_REPORT_OFF);
		$connection = @mysqli_connect($host, $user, $pass, $db_name, $port);
		if (!$connection) {
			error_log('LMS database connection failed (errno ' . mysqli_connect_errno() . ').');
			return null;
		}
		@mysqli_set_charset($connection, 'utf8mb4');
		return $connection;
	}

	function lms_esc($value): string {
		return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
	}

	function lms_is_valid_phone(string $phone): bool {
		$trimmed = trim($phone);
		if ($trimmed === '') {
			return false;
		}
		if (!preg_match('/^\+?[0-9()\s.-]+$/', $trimmed)) {
			return false;
		}
		$digits = preg_replace('/\D/', '', $trimmed);
		$len = strlen((string)$digits);
		return $len >= 7 && $len <= 15;
	}

	function lms_csrf_token(): string {
		if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		return $_SESSION['csrf_token'];
	}

	function lms_csrf_field(): string {
		return '<input type="hidden" name="csrf_token" value="' . lms_esc(lms_csrf_token()) . '">';
	}

	function lms_verify_csrf($submitted): bool {
		if (!is_string($submitted) || $submitted === '' || empty($_SESSION['csrf_token'])) {
			return false;
		}
		return hash_equals((string)$_SESSION['csrf_token'], $submitted);
	}

	function lms_require_post_csrf(string $fallback_message = 'Invalid or missing CSRF token.'): void {
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
			if (!headers_sent()) {
				header('Allow: POST');
				http_response_code(405);
			}
			exit('Method Not Allowed');
		}
		if (!lms_verify_csrf($_POST['csrf_token'] ?? '')) {
			if (!headers_sent()) {
				http_response_code(403);
			}
			exit($fallback_message);
		}
	}

	function lms_hash_password(string $plain): string {
		return password_hash($plain, PASSWORD_DEFAULT);
	}

	/**
	 * Verifies a password against either a modern password_hash() digest or a legacy plaintext value.
	 * Sets $needs_upgrade = true if a plaintext password matched or a hash needs rehashing.
	 */
	function lms_verify_password_compat(string $plain, string $stored, bool &$needs_upgrade): bool {
		$needs_upgrade = false;
		$info = password_get_info($stored);
		if (!empty($info['algo'])) {
			if (password_verify($plain, $stored)) {
				$needs_upgrade = password_needs_rehash($stored, PASSWORD_DEFAULT);
				return true;
			}
			return false;
		}
		if ($stored !== '' && hash_equals($stored, $plain)) {
			$needs_upgrade = true;
			return true;
		}
		return false;
	}

	/**
	 * Checks whether the password column in $table can safely hold a password_hash() string (>= 60 chars).
	 * Prevents silent truncation/lockout on legacy schemas with narrow VARCHAR password columns.
	 */
	function lms_password_column_supports_hash(mysqli $connection, string $table): bool {
		$allowed = array('users', 'admins');
		if (!in_array($table, $allowed, true)) {
			return false;
		}
		$stmt = mysqli_prepare(
			$connection,
			'SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
		);
		if (!$stmt) {
			return false;
		}
		$col = 'password';
		mysqli_stmt_bind_param($stmt, 'ss', $table, $col);
		$len = 0;
		if (mysqli_stmt_execute($stmt)) {
			$res = mysqli_stmt_get_result($stmt);
			if ($res && ($row = mysqli_fetch_assoc($res))) {
				$len = (int)($row['CHARACTER_MAXIMUM_LENGTH'] ?? 0);
			}
			if ($res) {
				mysqli_free_result($res);
			}
		}
		mysqli_stmt_close($stmt);
		return $len >= 60;
	}

	function lms_upgrade_password_hash(mysqli $connection, string $table, string $key_col, $key_val, string $plain): bool {
		$allowed_tables = array('users', 'admins');
		$allowed_keys = array('id', 'email');
		if (!in_array($table, $allowed_tables, true) || !in_array($key_col, $allowed_keys, true)) {
			return false;
		}
		if (!lms_password_column_supports_hash($connection, $table)) {
			error_log("LMS password hash upgrade skipped for {$table}.password: widen column to VARCHAR(255).");
			return false;
		}
		$new_hash = lms_hash_password($plain);
		$stmt = mysqli_prepare($connection, "UPDATE `{$table}` SET password = ? WHERE `{$key_col}` = ?");
		if (!$stmt) {
			return false;
		}
		if ($key_col === 'id') {
			$id_val = (int)$key_val;
			mysqli_stmt_bind_param($stmt, 'si', $new_hash, $id_val);
		} else {
			$str_val = (string)$key_val;
			mysqli_stmt_bind_param($stmt, 'ss', $new_hash, $str_val);
		}
		$ok = mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
		return $ok;
	}

	function lms_login_user(array $row): void {
		if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
			session_regenerate_id(true);
		}
		$_SESSION = array(
			'role' => 'user',
			'id' => (int)$row['id'],
			'name' => (string)$row['name'],
			'email' => (string)$row['email'],
			'last_activity' => time(),
			'csrf_token' => bin2hex(random_bytes(32)),
		);
	}

	function lms_login_admin(array $row): void {
		if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
			session_regenerate_id(true);
		}
		$_SESSION = array(
			'role' => 'admin',
			'name' => (string)$row['name'],
			'email' => (string)$row['email'],
			'last_activity' => time(),
			'csrf_token' => bin2hex(random_bytes(32)),
		);
		if (isset($row['id'])) {
			$_SESSION['admin_id'] = (int)$row['id'];
		}
	}

	function lms_is_user(): bool {
		return ($_SESSION['role'] ?? '') === 'user' && isset($_SESSION['id']) && isset($_SESSION['email']);
	}

	function lms_is_admin(): bool {
		return ($_SESSION['role'] ?? '') === 'admin' && isset($_SESSION['email']);
	}

	function lms_require_user(string $redirect = 'index.php'): void {
		if (!lms_is_user()) {
			if (!headers_sent()) {
				header('Location: ' . $redirect);
			}
			exit;
		}
	}

	function lms_require_admin(string $redirect = 'index.php'): void {
		if (!lms_is_admin()) {
			if (!headers_sent()) {
				if (lms_is_user()) {
					http_response_code(403);
					exit('Forbidden: administrator access required.');
				}
				header('Location: ' . $redirect);
			}
			exit;
		}
	}
}
?>
