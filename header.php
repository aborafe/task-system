<!DOCTYPE html>
<html>

<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<script src="js/script.js" defer></script>
</head>
<?php
// Notification Logic (if user is logged in)
$unreadCount = 0;
if (isset($_SESSION['user_id'])) {
	$nStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
	$nStmt->execute([$_SESSION['user_id']]);
	$unreadCount = $nStmt->fetchColumn();
}
?>

<body>
	<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">SIDE <b>BAR</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>

		<div style="display:flex; align-items:center;">
			<a href="notifications.php" class="notification-bell">
				<i class="fa fa-bell" aria-hidden="true"></i>
				<?php if ($unreadCount > 0): ?>
					<span class="badge"><?php echo $unreadCount; ?></span>
				<?php endif; ?>
			</a>
			<i class="fa fa-user" aria-hidden="true" style="margin-left:20px;"></i>
		</div>
	</header>
	<div class="body">