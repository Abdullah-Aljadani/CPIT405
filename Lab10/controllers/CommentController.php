<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Comment controller
 *
 * GET  CommentController.php                list comments and show the comment form
 * POST CommentController.php  action=add    validate and insert a comment
 * POST CommentController.php  action=delete delete a comment
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Player.php';

$statusMessages = [
    'added'   => 'Thanks! Your comment was posted.',
    'deleted' => 'The comment was deleted.',
];

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $isPost ? ($_POST['action'] ?? '') : 'list';

// Variables the comments view needs, shared by the list and the "form has errors" cases
function commentsPage(array $errors = [], array $old = [], string $message = ''): array
{
    return [
        'pageTitle'  => 'Fan comments',
        'activePage' => 'comments',
        'comments'   => Comment::all(),
        'players'    => Player::namesById(),
        'errors'     => $errors,
        'old'        => $old,
        'message'    => $message,
    ];
}

try {
    switch ($action) {
        case 'add':
            $playerId = (int) ($_POST['player_id'] ?? 0);
            $author = trim($_POST['author'] ?? '');
            $body = trim($_POST['body'] ?? '');

            $errors = [];
            if (!Player::exists($playerId)) {
                $errors['player_id'] = 'Choose a player.';
            }
            if (mb_strlen($author) < 2 || mb_strlen($author) > 60) {
                $errors['author'] = 'Enter a name between 2 and 60 characters.';
            }
            if ($body === '' || mb_strlen($body) > 500) {
                $errors['body'] = 'Write a comment of up to 500 characters.';
            }

            if ($errors) {
                render('comments', commentsPage($errors, $_POST));
                break;
            }

            Comment::create($playerId, $author, $body);
            redirect('CommentController.php?status=added');

        case 'delete':
            Comment::delete((int) ($_POST['id'] ?? 0));
            redirect('CommentController.php?status=deleted');

        default:
            if ($isPost) {
                redirect('CommentController.php');
            }
            render('comments', commentsPage([], [], $statusMessages[$_GET['status'] ?? ''] ?? ''));
    }
} catch (PDOException $exception) {
    renderDatabaseError();
}
