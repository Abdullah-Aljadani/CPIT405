<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Player controller
 *
 * GET  PlayerController.php                     list players (with ?search= and ?team= filters)
 * GET  PlayerController.php?action=new          show the "add player" form
 * POST PlayerController.php  action=add         validate and insert a player
 * POST PlayerController.php  action=delete      delete a player
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Player.php';
require_once __DIR__ . '/../models/Team.php';

$statusMessages = [
    'added'   => 'The player was added.',
    'deleted' => 'The player was deleted.',
    'missing' => 'That player no longer exists.',
];

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $isPost ? ($_POST['action'] ?? '') : ($_GET['action'] ?? 'list');

try {
    switch ($action) {
        case 'add':
            $input = [
                'name'     => trim($_POST['name'] ?? ''),
                'team_id'  => (int) ($_POST['team_id'] ?? 0),
                'points'   => readNumber('points', 0, 60),
                'rebounds' => readNumber('rebounds', 0, 30),
                'assists'  => readNumber('assists', 0, 20),
            ];

            $errors = [];
            $nameLength = mb_strlen($input['name']);
            if ($nameLength < 2 || $nameLength > 100) {
                $errors['name'] = 'Enter a name between 2 and 100 characters.';
            }
            if (!Team::exists($input['team_id'])) {
                $errors['team_id'] = 'Choose a team.';
            }
            if ($input['points'] === null) {
                $errors['points'] = 'Points must be a number from 0 to 60.';
            }
            if ($input['rebounds'] === null) {
                $errors['rebounds'] = 'Rebounds must be a number from 0 to 30.';
            }
            if ($input['assists'] === null) {
                $errors['assists'] = 'Assists must be a number from 0 to 20.';
            }

            if ($errors) {
                // Show the form again with the user's input and the errors
                render('add-player', [
                    'pageTitle'  => 'Add a player',
                    'activePage' => 'add',
                    'teams'      => Team::labelsById(),
                    'errors'     => $errors,
                    'old'        => array_merge($_POST, ['team_id' => $input['team_id']]),
                ]);
                break;
            }

            Player::create($input['name'], $input['team_id'], $input['points'], $input['rebounds'], $input['assists']);
            redirect('PlayerController.php?status=added');

        case 'delete':
            $deleted = Player::delete((int) ($_POST['id'] ?? 0));
            redirect('PlayerController.php?status=' . ($deleted ? 'deleted' : 'missing'));

        case 'new':
            render('add-player', [
                'pageTitle'  => 'Add a player',
                'activePage' => 'add',
                'teams'      => Team::labelsById(),
                'errors'     => [],
                'old'        => [],
            ]);
            break;

        default:
            if ($isPost) {
                redirect('PlayerController.php');
            }
            $search = trim($_GET['search'] ?? '');
            $teamId = (int) ($_GET['team'] ?? 0);

            render('players', [
                'pageTitle'  => 'Player stats',
                'activePage' => 'players',
                'players'    => Player::search($search, $teamId),
                'teams'      => Team::labelsById(),
                'total'      => Player::count(),
                'search'     => $search,
                'teamId'     => $teamId,
                'message'    => $statusMessages[$_GET['status'] ?? ''] ?? '',
            ]);
    }
} catch (PDOException $exception) {
    renderDatabaseError();
}
