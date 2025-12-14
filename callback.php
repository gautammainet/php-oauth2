<?php
session_start();
require_once __DIR__ . '/config.php';

if (isset($_GET['error'])) {
    echo 'Error: ' . htmlspecialchars($_GET['error']);
    exit;
}

if (!isset($_GET['code']) || !isset($_GET['state'])) {
    echo 'Invalid response from provider.';
    exit;
}

$code = $_GET['code'];
$state = $_GET['state'];

if (!isset($_SESSION['oauth_state']) || $state !== $_SESSION['oauth_state']) {
    echo 'Invalid state (possible CSRF).';
    exit;
}

// Exchange code for access token with Google
$post = [
    'code' => $code,
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$response = curl_exec($ch);
if ($response === false) {
    echo 'Curl error: ' . curl_error($ch);
    exit;
}
curl_close($ch);

$data = json_decode($response, true);
if (!isset($data['access_token'])) {
    echo 'Failed to obtain access token.';
    var_dump($data);
    exit;
}

$accessToken = $data['access_token'];
$_SESSION['access_token'] = $accessToken;

// Fetch user info from Google
$ch = curl_init(GOOGLE_USERINFO_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken,
    'User-Agent: php-oauth-sample',
    'Accept: application/json'
]);
$userJson = curl_exec($ch);
if ($userJson === false) {
    echo 'Curl error: ' . curl_error($ch);
    exit;
}
curl_close($ch);
$user = json_decode($userJson, true);

if (!$user) {
    echo 'Failed to fetch user info.';
    exit;
}

$_SESSION['user'] = $user;

// Redirect to profile
header('Location: profile.php');
exit;
?>