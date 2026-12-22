<?php

declare(strict_types=1);

/**
 * PHP version 8.6+
 *
 * @package Queens\Board\StateManager
 * @author  Dennis Roof <dennis.roof.it@gmail.com>
 */

namespace Queens\Board;

/**
 * Board state manager for adding and reverting queen moves.
 */
final class StateManager
{
    /**
     * Array with all boards, each board represent a queen move.
     * 
     * @var list<Board> $boards
     */
    private array $boards = [];

    /**
     * Add a board with the next queen piece.
     *
     * @param Board $board Board to be added to the state manager.
     *
     * @return StateManager This state manager with the board instance added.
     */
    public function addBoard(Board $board): StateManager
    {
        $this->boards[] = $board;
        
        return $this;
    }

    /**
     * Revert the last board move.
     *
     * @return StateManager This state manager with the reverted state.
     */
    public function revertState(): StateManager
    {
        array_pop($this->boards);
        
        return $this;
    }

    /**
     * Get the current board
     *
     * @return ?Board The current (latest) board with all the queen moves done so far.
     */
    #[\NoDiscard]
    public function getBoard(): ?Board
    {
        return array_last($this->boards);
    }

    /**
     * Clone the current board for the next queen move.
     *
     * @return ?Board Clone of the current board, to modify for the next queen move.
     */
    #[\NoDiscard]
    public function cloneBoard(): ?Board
    {
        if (empty($this->boards)) {
            return null;
        }

        return clone array_last($this->boards);
    }

    /**
     * Count number of boards in the state manager, this equals the number of moves.
     *
     * @return int Number of board states = total number of queen moves on the board.
     */
    #[\NoDiscard]
    public function countStates(): int
    {
        return count($this->boards);
    }
}
