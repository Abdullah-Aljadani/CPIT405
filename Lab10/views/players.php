<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Player stats page (was index.html in Lab 5)
 * Rendered by controllers/PlayerController.php
 * Labs 11/12: js/script.js filters and deletes rows with Ajax (controllers/ApiController.php)
 */

if (!defined('APP_RUNNING')) {
    header('Location: ../controllers/PlayerController.php');
    exit;
}

require __DIR__ . '/partials/header.php';
?>
		<?php if ($message !== ''): ?>
			<p class="notice" role="status"><?= e($message) ?></p>
		<?php endif; ?>
		<p id="ajax-status" class="notice" role="status" aria-live="polite" hidden></p>

		<form class="table-filters" action="../controllers/PlayerController.php" method="get" aria-label="Table filters">
			<label for="search">Search players
				<input type="search" id="search" name="search" value="<?= e($search) ?>" placeholder="Search by player name...">
			</label>
			<label for="team-filter">Team
				<select id="team-filter" name="team">
					<option value="0">All teams</option>
					<?php foreach ($teams as $id => $label): ?>
						<option value="<?= e($id) ?>"<?= $id === $teamId ? ' selected' : '' ?>><?= e($label) ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<fieldset class="format-choice">
				<legend>Ajax response</legend>
				<label><input type="radio" name="format" value="json" checked> JSON</label>
				<label><input type="radio" name="format" value="xml"> XML</label>
			</fieldset>
			<button type="submit">Filter</button>
			<a id="clear-filters" class="text-link" href="../controllers/PlayerController.php"<?= $search === '' && $teamId === 0 ? ' hidden' : '' ?>>Clear</a>
			<p id="result-count" aria-live="polite"><?= count($players) ?> of <?= $total ?> players</p>
		</form>

		<div class="table-wrap">
			<table id="player-stats">
				<caption class="sr-only">NBA player statistics. Choose a column heading to sort.</caption>
				<thead>
					<tr>
						<th scope="col" data-type="text">Name <span aria-hidden="true">↕</span></th>
						<th scope="col" data-type="text">Team <span aria-hidden="true">↕</span></th>
						<th scope="col" data-type="number" aria-sort="descending">Points <span aria-hidden="true">↕</span></th>
						<th scope="col" data-type="number">Rebounds <span aria-hidden="true">↕</span></th>
						<th scope="col" data-type="number">Assists <span aria-hidden="true">↕</span></th>
						<th scope="col" class="no-sort"><span class="sr-only">Actions</span></th>
					</tr>
				</thead>
				<tbody id="player-rows">
					<?php foreach ($players as $player): ?>
						<tr>
							<td><?= e($player['name']) ?></td>
							<td><?= e($teams[(int) $player['team_id']] ?? 'Unknown team') ?></td>
							<td><?= e($player['points']) ?></td>
							<td><?= e($player['rebounds']) ?></td>
							<td><?= e($player['assists']) ?></td>
							<td>
								<form class="delete-form" action="../controllers/PlayerController.php" method="post"
									data-confirm="Delete <?= e($player['name']) ?>? Their comments will be deleted too.">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="id" value="<?= e($player['id']) ?>">
									<button type="submit" class="danger-button">Delete<span class="sr-only"> <?= e($player['name']) ?></span></button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p id="empty-message" class="empty-message"<?= $players ? ' hidden' : '' ?>>No players match your search.</p>
		</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
