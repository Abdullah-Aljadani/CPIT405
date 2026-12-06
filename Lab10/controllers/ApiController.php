<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Labs 11/12 - Ajax controller
 *
 * Called by js/script.js with XMLHttpRequest. It asks the models for an array,
 * then converts that array to JSON or XML (?format=json | ?format=xml).
 *
 * GET  ApiController.php?action=players&search=&team=&format=json   filtered player list
 * POST ApiController.php  action=delete_player  id=..  format=json   delete one player
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Player.php';
require_once __DIR__ . '/../models/Team.php';

$format = ($_REQUEST['format'] ?? 'json') === 'xml' ? 'xml' : 'json';
$action = $_REQUEST['action'] ?? '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Sends $data as JSON or XML and stops
function respond(array $data, string $format, int $status = 200): never
{
    http_response_code($status);
    header('Cache-Control: no-store');

    if ($format === 'xml') {
        header('Content-Type: application/xml; charset=utf-8');
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;
        $document->appendChild(arrayToXml($document, 'response', $data));
        echo $document->saveXML();
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// Turns a PHP array into an XML element. A list like "players" becomes repeated <player> elements.
function arrayToXml(DOMDocument $document, string $name, array $data): DOMElement
{
    $element = $document->createElement($name);
    foreach ($data as $key => $value) {
        $childName = is_int($key) ? rtrim($name, 's') : $key;
        if (is_array($value)) {
            $element->appendChild(arrayToXml($document, $childName, $value));
        } else {
            $text = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            $child = $document->createElement($childName);
            $child->appendChild($document->createTextNode($text));
            $element->appendChild($child);
        }
    }
    return $element;
}

try {
    switch ($action) {
        case 'players':
            $search = trim($_GET['search'] ?? '');
            $teamId = (int) ($_GET['team'] ?? 0);
            $teams = Team::labelsById();

            $players = [];
            foreach (Player::search($search, $teamId) as $player) {
                $players[] = [
                    'id'       => (int) $player['id'],
                    'name'     => $player['name'],
                    'team'     => $teams[(int) $player['team_id']] ?? 'Unknown team',
                    'points'   => $player['points'],
                    'rebounds' => $player['rebounds'],
                    'assists'  => $player['assists'],
                ];
            }

            respond([
                'success' => true,
                'total'   => Player::count(),
                'count'   => count($players),
                'players' => $players,
            ], $format);

        case 'delete_player':
            if (!$isPost) {
                respond(['success' => false, 'message' => 'Use POST to delete a player.'], $format, 405);
            }
            $deleted = Player::delete((int) ($_POST['id'] ?? 0));
            respond([
                'success' => $deleted,
                'message' => $deleted ? 'The player was deleted.' : 'That player no longer exists.',
                'total'   => Player::count(),
            ], $format, $deleted ? 200 : 404);

        default:
            respond(['success' => false, 'message' => 'Unknown action.'], $format, 400);
    }
} catch (PDOException $exception) {
    respond(['success' => false, 'message' => 'Could not reach the database. Is MySQL running?'], $format, 500);
}
