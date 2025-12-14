<?php
session_start();
if (!isset($_SESSION['access_token']) || !isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your GitHub Profile</title>
</head>
<body>
    <h1>Authenticated as <?php echo htmlspecialchars($user['email'] ?? ($user['name'] ?? '')); ?></h1>
    <p>Subject (sub): <?php echo htmlspecialchars($user['sub'] ?? ($user['id'] ?? '')); ?></p>
    <p>Name: <?php echo htmlspecialchars($user['name'] ?? ''); ?></p>
    <p>Email: <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
    <p><img src="<?php echo htmlspecialchars($user['picture'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" alt="avatar" width="100"></p>
    <p><a href="logout.php">Log out</a></p>
</body>
</html>