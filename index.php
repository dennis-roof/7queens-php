<?php

declare(strict_types=1);

/**
 * Display all "7 Queens" solutions on screen, either in browser or in console.
 * For PHP CLI: "php index.php"
 *
 * PHP version: 8.6+
 * Tested with PHP version 8.6
 *
 * @author Dennis Roof <dennis.roof.it@gmail.com>
 */

require __DIR__ . '/vendor/autoload.php';

use Queens\QueensSolver;
use Queens\Board\{Board, StateManager};

// Set board size, the Queens problem solver will attempt find solutions for any size
$boardSize = 7;

// Initiate the Queens problem solver
$queensSolver = new QueensSolver(
    board: new Board(size: $boardSize),
    stateManager: new StateManager()
);

// Retrieve all possible solutions from the Queens problem solver
$solutions = $queensSolver->findAllSolutions();

// Display all found solutions and total number of solutions
// On these boards, 0 is an empty spot and 1 is a queen piece
if (php_sapi_name() !== 'cli') {
    echo '<pre>' . PHP_EOL;
}

echo 'Solutions (0 is an empty spot, 1 is a queen piece):' . PHP_EOL;

foreach ($solutions as $boardRows) {
    echo '---' . PHP_EOL;

    $boardOutput = array_reduce($boardRows, static function(string $boardOutput, array $boardRow): string {
        $boardOutput .= implode('', $boardRow) . PHP_EOL;
        return $boardOutput;
    }, '');

    echo $boardOutput;
}

echo '---' . PHP_EOL;
echo 'Total of ' . count($solutions) . ' unique solutions found for board size: ';
echo $boardSize . '!' . PHP_EOL;
