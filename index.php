<?php
session_start();
require_once __DIR__ . '/config.php';

// Create a random state for basic CSRF protection
$state = bin2hex(random_bytes(8));
$_SESSION['oauth_state'] = $state;
$authUrl = build_google_authorize_url($state);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>PHP OAuth2 — GitHub Example</title>
</head>
<body>
    <h1>PHP OAuth2 — Google Example</h1>
    <p><a href="<?php echo htmlspecialchars($authUrl, ENT_QUOTES, 'UTF-8'); ?>">Login with GitHub</a></p>
</body>
</html>