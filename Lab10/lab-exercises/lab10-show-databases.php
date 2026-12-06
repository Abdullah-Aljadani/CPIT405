<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Exercise 3: connect to MariaDB and list all databases
 */

$databases = [];
$error = '';

try {
    // XAMPP defaults: user root, empty password. No database is selected.
    $connection = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $databases = $connection->query('SHOW DATABASES;')->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $exception) {
    $error = 'Could not connect to MariaDB. Start MySQL in the XAMPP Control Panel.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Lab 10 - SHOW DATABASES</title>
	<style>body{font-family:system-ui,sans-serif;max-width:640px;margin:2rem auto}code{background:#eee;padding:0 4px}</style>
</head>
<body>
	<h1>Databases on this server</h1>
	<p>Name: Abdullah Aljadani | ID: 2342239</p>
	<p>Query: <code>SHOW DATABASES;</code></p>
	<?php if ($error !== ''): ?>
		<p style="color:#b00"><?= htmlspecialchars($error) ?></p>
	<?php else: ?>
		<ol>
			<?php foreach ($databases as $name): ?>
				<li><?= htmlspecialchars($name) ?></li>
			<?php endforeach; ?>
		</ol>
		<p><?= count($databases) ?> databases found.</p>
	<?php endif; ?>
</body>
</html>
