<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 11 - Exercises 1 and 2: the table as a PHP array with keys, translated to JSON
 *
 *   | Name     | Total |
 *   |----------|-------|
 *   | Mohammad | 4     |
 *   | Fahad    | 3.5   |
 */

// 1) The table stored as an array; each row uses the column names as keys
$table = [
    ['Name' => 'Mohammad', 'Total' => 4],
    ['Name' => 'Fahad', 'Total' => 3.5],
];

// 2) Translate it to JSON with json_encode
header('Content-Type: application/json; charset=utf-8');
echo json_encode($table);
