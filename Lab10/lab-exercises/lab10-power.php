<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Exercise 1: power function (recursive and iterative)
 */

// Recursive: base^exp = base * base^(exp - 1), and base^0 = 1
function powerRecursive(float $base, int $exp): float
{
    if ($exp < 0) {
        return 1 / powerRecursive($base, -$exp);
    }
    if ($exp === 0) {
        return 1;
    }
    return $base * powerRecursive($base, $exp - 1);
}

// Iterative: multiply the base by itself $exp times
function powerIterative(float $base, int $exp): float
{
    $result = 1;
    for ($i = 0; $i < abs($exp); $i++) {
        $result *= $base;
    }
    return $exp < 0 ? 1 / $result : $result;
}

$tests = [[2, 10], [3, 4], [5, 0], [2, -2], [1.5, 3]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Lab 10 - Power function</title>
	<style>body{font-family:system-ui,sans-serif;max-width:640px;margin:2rem auto}td,th{border:1px solid #ccc;padding:6px 12px}table{border-collapse:collapse}</style>
</head>
<body>
	<h1>Power function</h1>
	<p>Name: Abdullah Aljadani | ID: 2342239</p>
	<table>
		<tr><th>Base</th><th>Exponent</th><th>Recursive</th><th>Iterative</th></tr>
		<?php foreach ($tests as [$base, $exp]): ?>
			<tr>
				<td><?= $base ?></td>
				<td><?= $exp ?></td>
				<td><?= powerRecursive($base, $exp) ?></td>
				<td><?= powerIterative($base, $exp) ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
</body>
</html>
