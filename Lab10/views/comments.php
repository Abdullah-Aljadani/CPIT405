<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Fan comments page
 * Rendered by controllers/CommentController.php
 */

if (!defined('APP_RUNNING')) {
    header('Location: ../controllers/CommentController.php');
    exit;
}

require __DIR__ . '/partials/header.php';
?>
		<?php if ($message !== ''): ?>
			<p class="notice" role="status"><?= e($message) ?></p>
		<?php endif; ?>

		<div class="two-columns">
			<section class="panel" aria-labelledby="comment-form-heading">
				<h2 id="comment-form-heading">Leave a comment</h2>
				<?php if ($errors): ?>
					<p class="notice notice-error" role="alert">Please fix the highlighted fields.</p>
				<?php endif; ?>

				<form class="stacked-form" action="../controllers/CommentController.php" method="post" novalidate>
					<input type="hidden" name="action" value="add">

					<label for="player_id">Player
						<select id="player_id" name="player_id" required>
							<option value="">Choose a player</option>
							<?php foreach ($players as $id => $name): ?>
								<option value="<?= e($id) ?>"<?= (int) ($old['player_id'] ?? 0) === $id ? ' selected' : '' ?>><?= e($name) ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<?php if (isset($errors['player_id'])): ?><p class="field-error"><?= e($errors['player_id']) ?></p><?php endif; ?>

					<label for="author">Your name
						<input id="author" name="author" type="text" maxlength="60" required value="<?= e($old['author'] ?? '') ?>">
					</label>
					<?php if (isset($errors['author'])): ?><p class="field-error"><?= e($errors['author']) ?></p><?php endif; ?>

					<label for="body">Comment
						<textarea id="body" name="body" rows="4" maxlength="500" required><?= e($old['body'] ?? '') ?></textarea>
					</label>
					<?php if (isset($errors['body'])): ?><p class="field-error"><?= e($errors['body']) ?></p><?php endif; ?>

					<div class="form-actions">
						<button type="submit">Post comment</button>
					</div>
				</form>
			</section>

			<section class="panel" aria-labelledby="comments-heading">
				<h2 id="comments-heading">Latest comments (<?= count($comments) ?>)</h2>
				<?php if (!$comments): ?>
					<p class="empty-message">No comments yet. Be the first!</p>
				<?php else: ?>
					<ul class="comments-list">
						<?php foreach ($comments as $comment): ?>
							<li>
								<p class="comment-meta">
									<strong><?= e($comment['author']) ?></strong> on
									<strong><?= e($players[(int) $comment['player_id']] ?? 'a deleted player') ?></strong>
									<time datetime="<?= e($comment['created_at']) ?>"><?= e(date('M j, Y g:i a', strtotime($comment['created_at']))) ?></time>
								</p>
								<p class="comment-body"><?= e($comment['body']) ?></p>
								<form class="delete-form" action="../controllers/CommentController.php" method="post" data-confirm="Delete this comment?">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="id" value="<?= e($comment['id']) ?>">
									<button type="submit" class="danger-button small">Delete</button>
								</form>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>
		</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
