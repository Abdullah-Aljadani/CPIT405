<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Shared page header (expects $pageTitle and $activePage)
 */

if (!defined('APP_RUNNING')) {
    header('Location: ../../controllers/PlayerController.php');
    exit;
}

$navLinks = [
    'players'  => ['Player stats', '../controllers/PlayerController.php'],
    'add'      => ['Add a player', '../controllers/PlayerController.php?action=new'],
    'comments' => ['Fan comments', '../controllers/CommentController.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($pageTitle) ?> | CPIT-405 Lab 10 - NBA Player Stats</title>
	<link rel="stylesheet" href="../css/styles.css">
	<script>
		// Apply the saved theme before the page paints, so there is no flash
		if (localStorage.getItem("theme") === "dark") document.documentElement.classList.add("dark-mode");
	</script>
</head>
<body>
	<main class="container">
		<header>
			<div>
				<p class="eyebrow">CPIT-405 / LAB 10</p>
				<h1>NBA Player Stats</h1>
				<p class="subtitle">Player data stored in MariaDB and served with PHP.</p>
				<p class="student-info">Name: Abdullah Aljadani | ID: 2342239</p>
			</div>
			<button id="dark-mode-toggle" type="button">Dark mode</button>
		</header>

		<nav class="site-nav" aria-label="Main">
<?php foreach ($navLinks as $key => [$label, $href]): ?>
			<a href="<?= e($href) ?>"<?= $key === $activePage ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach; ?>
		</nav>
