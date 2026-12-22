<?php

declare(strict_types=1);

/**
 * PHP version 8.6+
 *
 * @package Queens\QueensSolver
 * @author  Dennis Roof <dennis.roof.it@gmail.com>
 */

namespace Queens;

use Queens\Board\{Board, StateManager};

/**
 * Uses the simplest queens problem strategy I could think of:
 * - Place queens on the board until all valid moves are taken.
 * - If no solution found: revert move, mark move as invalid and try again.
 * - If solution is found: store solution and pretend no solution was found
 *   to trick the solver into finding all solutions.
 */
final class QueensSolver
{
    public function __construct(
        private Board $board,
        private StateManager $stateManager
    ) {}

    /**
     * Each state in the state manager represents a queen move on the board.
     * So when the number of states equals the board size, a solution is found.
     * For example: 7 queen moves on a board size 7.
     *
     * @return bool Is problem solved, true or false.
     */
    #[\NoDiscard]
    private function isSolved(): bool
    {
        $numberOfQueenPieces = ($this->stateManager->countStates() - 1);
        $boardSize = $this->stateManager->getBoard()?->size;
        
        return ($numberOfQueenPieces === $boardSize);
    }

    /**
     * Find all solutions for the queens problem using the strategy described above.
     *
     * @return array<array<array<int>>> An array of 2D boards with all solutions.
     */
    #[\NoDiscard]
    public function findAllSolutions(): array
    {
        // Storage for all solutions
        $solutions = [];
        
        // Add the initial board state (no queens)
        $this->stateManager->addBoard(board: clone $this->board);
        
        while (true) {
            // If the state manager no longer has any boards, break
            $board = $this->stateManager->getBoard();

            if ($board === null) {
                break;
            }
            
            // When a unique solution is found, store this solutions
            if ($this->isSolved()) {
                $solutions[] = $board->board;
            }
            
            // Find a valid move for the next queen piece
            $move = $board->findValidMove();
            
            // Either when no valid moves are found or a solution is found
            if ($move === null || $this->isSolved()) {
                do {
                    // Remember this wrong solution for the queen position
                    $wrongBoard = $this->stateManager->getBoard();
                    
                    // Revert the queen move
                    $board = $this->stateManager->revertState()->getBoard();

                    if ($board === null || $wrongBoard === null) {
                        break;
                    }
                    
                    // Invalidate the queen move from the wrong solution
                    $this->stateManager->getBoard()?->invalidateMove(
                        x: $wrongBoard->posX,
                        y: $wrongBoard->posY
                    );
                    
                    // Now find the next valid move, excluding the previous wrong one
                    $move = $board->findValidMove();
                } while ($move === null);
            }
            
            // If valid move is found, add the board with queen to the state manager
            if ($board !== null && $move !== null) {
                $board = $this->stateManager->cloneBoard();

                if ($board !== null) {
                    $this->stateManager->addBoard(board: $board->addQueen(posX: $move->x, posY: $move->y));
                }
            }
        }
        
        // Return all found solutions
        return $solutions;
    }
}
