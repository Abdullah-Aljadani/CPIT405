<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Add player form
 * Rendered by controllers/PlayerController.php?action=new
 */

if (!defined('APP_RUNNING')) {
    header('Location: ../controllers/PlayerController.php?action=new');
    exit;
}

require __DIR__ . '/partials/header.php';

// Prints the error for one field, if there is one
$fieldError = function (string $field) use ($errors): string {
    return isset($errors[$field])
        ? '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>'
        : '';
};
$describedBy = fn(string $field): string => isset($errors[$field]) ? ' aria-describedby="' . e($field) . '-error" aria-invalid="true"' : '';
?>
		<section class="panel" aria-labelledby="add-heading">
			<h2 id="add-heading">Add a player</h2>
			<?php if ($errors): ?>
				<p class="notice notice-error" role="alert">Please fix the highlighted fields.</p>
			<?php endif; ?>

			<form class="stacked-form" action="../controllers/PlayerController.php" method="post" novalidate>
				<input type="hidden" name="action" value="add">

				<label for="name">Player name
					<input id="name" name="name" type="text" maxlength="100" required
						value="<?= e($old['name'] ?? '') ?>"<?= $describedBy('name') ?>>
				</label>
				<?= $fieldError('name') ?>

				<label for="team_id">Team
					<select id="team_id" name="team_id" required<?= $describedBy('team_id') ?>>
						<option value="">Choose a team</option>
						<?php foreach ($teams as $id => $label): ?>
							<option value="<?= e($id) ?>"<?= (int) ($old['team_id'] ?? 0) === $id ? ' selected' : '' ?>><?= e($label) ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<?= $fieldError('team_id') ?>

				<div class="number-row">
					<div>
						<label for="points">Points per game
							<input id="points" name="points" type="number" min="0" max="60" step="0.1" required
								value="<?= e($old['points'] ?? '') ?>"<?= $describedBy('points') ?>>
						</label>
						<?= $fieldError('points') ?>
					</div>
					<div>
						<label for="rebounds">Rebounds
							<input id="rebounds" name="rebounds" type="number" min="0" max="30" step="0.1" required
								value="<?= e($old['rebounds'] ?? '') ?>"<?= $describedBy('rebounds') ?>>
						</label>
						<?= $fieldError('rebounds') ?>
					</div>
					<div>
						<label for="assists">Assists
							<input id="assists" name="assists" type="number" min="0" max="20" step="0.1" required
								value="<?= e($old['assists'] ?? '') ?>"<?= $describedBy('assists') ?>>
						</label>
						<?= $fieldError('assists') ?>
					</div>
				</div>

				<div class="form-actions">
					<button type="submit">Save player</button>
					<a class="text-link" href="../controllers/PlayerController.php">Cancel</a>
				</div>
			</form>
		</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
