<?php
/**
 * Unit regression tests for includes/bootstrap.php (no database required).
 * Run with: php tests/security_smoke.php
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

function assert_true(bool $condition, string $message): void {
	if (!$condition) {
		fwrite(STDERR, "FAIL: {$message}\n");
		exit(1);
	}
}

// 1. Phone validation (accepts common formatted numbers, rejects junk)
assert_true(lms_is_valid_phone('9876543210'), 'Plain 10-digit phone should pass');
assert_true(lms_is_valid_phone('+91 98765-43210'), 'International formatted phone should pass');
assert_true(lms_is_valid_phone('(555) 123-4567'), 'Parenthesized phone should pass');
assert_true(!lms_is_valid_phone('abc1234567'), 'Alphabetic phone should fail');
assert_true(!lms_is_valid_phone('12345'), 'Too-short phone should fail');
assert_true(!lms_is_valid_phone(''), 'Empty phone should fail');

// 2. HTML escaping
assert_true(lms_esc('<script>"x"</script>') === '&lt;script&gt;&quot;x&quot;&lt;/script&gt;', 'HTML escaping failed');

// 3. Backward-compatible password verification & hashing
$hash = lms_hash_password('StrongPass!123');
assert_true(password_get_info($hash)['algo'] !== null && password_get_info($hash)['algo'] !== 0, 'Generated hash must use password_hash()');

$needs_upgrade = false;
assert_true(lms_verify_password_compat('StrongPass!123', $hash, $needs_upgrade), 'Valid hashed password must verify');
assert_true(!$needs_upgrade, 'Fresh hash should not require upgrade');
assert_true(!lms_verify_password_compat('WrongPass', $hash, $needs_upgrade), 'Wrong password must fail');

$needs_upgrade = false;
assert_true(lms_verify_password_compat('LegacyPlain', 'LegacyPlain', $needs_upgrade), 'Legacy plaintext must still verify');
assert_true($needs_upgrade, 'Legacy plaintext must flag needs_upgrade=true');
assert_true(!lms_verify_password_compat('WrongPlain', 'LegacyPlain', $needs_upgrade), 'Wrong legacy plaintext must fail');

// 4. Role separation & session login helpers
$_SESSION = array();
lms_login_user(array('id' => 42, 'name' => 'Student QA', 'email' => 'student@qa.test'));
assert_true(lms_is_user(), 'Student login must set user role');
assert_true(!lms_is_admin(), 'Student login must NOT grant admin role');

$token = lms_csrf_token();
assert_true(strlen($token) === 64, 'CSRF token must be 64 hex chars');
assert_true(lms_verify_csrf($token), 'Matching CSRF token must verify');
assert_true(!lms_verify_csrf('bad-token'), 'Wrong CSRF token must fail');
assert_true(!lms_verify_csrf(''), 'Empty CSRF token must fail');

lms_login_admin(array('id' => 1, 'name' => 'Admin QA', 'email' => 'admin@qa.test'));
assert_true(lms_is_admin(), 'Admin login must set admin role');
assert_true(!lms_is_user(), 'Admin login must NOT impersonate user role');
assert_true(lms_csrf_token() !== $token, 'Role login must rotate CSRF token');

echo "All LMS bootstrap security tests passed.\n";
