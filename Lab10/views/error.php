<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Error page
 */

if (!defined('APP_RUNNING')) {
    header('Location: ../controllers/PlayerController.php');
    exit;
}

require __DIR__ . '/partials/header.php';
?>
		<section class="panel" aria-labelledby="error-heading">
			<h2 id="error-heading">Something went wrong</h2>
			<p class="notice notice-error" role="alert"><?= e($message) ?></p>
		</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
