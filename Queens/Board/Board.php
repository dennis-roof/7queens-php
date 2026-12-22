<?php

declare(strict_types=1);

/**
 * PHP version 8.6+
 *
 * @package Queens\Board\Board
 * @author  Dennis Roof <dennis.roof.it@gmail.com>
 */

namespace Queens\Board;

/**
 * Board with information about size, queen pieces and valid moves for the next queen
 */
final class Board
{
    /**
     * X and Y position of the latest queen piece added to the board.
     */
    public private(set) int $posX = -1;
    public private(set) int $posY = -1;

    /**
     * Board size
     */
    public private(set) int $size = 0;

    /**
     * Board with the queen pieces.
     * 
     * @var array<array<int>> $board
     */
    public private(set) array $board = [];

    /**
     * Board with all remaining valid moves for the next queen piece.
     * 
     * @var array<array<int>> $validMoves
     */
    public private(set) array $validMoves = [];

    /**
     * Create a new board with a given board size.
     *
     * @param int $size Size of the board.
     */
    public function __construct(int $size)
    {
        if ($size <= 0) {
            throw new \ValueError('board size must be a positive number');
        }

        $this->size = $size;
        
        // On the board, 0 is an empty spot and 1 is a queen piece
        $this->board = $this->generateBoard(boardSize: $size, filler: 0);
        
        // On the valid moves map, 0 is an invalid move and 1 is a valid move
        $this->validMoves = $this->generateBoard(boardSize: $size, filler: 1);
    }

    /**
     * 2D board generator for the queen pieces and valid moves.
     *
     * @param int $boardSize Size of the board to generated.
     * @param int $filler    Integer value to fill the entire board with.
     *
     * @return array<array<int>> Generated 2D board with specific size and filler values.
     */
    #[\NoDiscard]
    private function generateBoard(int $boardSize, int $filler): array
    {
        return array_fill(0, $boardSize, array_fill(
            0, $boardSize, $filler)
        );
    }

    /**
     * Manually invalidate a specific move for the next queen piece.
     *
     * @param int $x X-coordinate of the move to invalidate.
     * @param int $y Y-coordinate of the move to invalidate.
     *
     * @return Board This board with the specified move invalidated.
     */
    public function invalidateMove(int $x, int $y): Board
    {
        $this->validMoves[$y][$x] = 0;
        
        return $this;
    }

    /**
     * Find a valid move for the next queen piece.
     *
     * @return ?Move
     */
    #[\NoDiscard]
    public function findValidMove(): ?Move
    {
        for ($y = 0; $y < count($this->validMoves); $y++) {
            for ($x = 0; $x < count($this->validMoves[$y]); $x++) {
                if ($this->validMoves[$y][$x] === 1) {
                    return new Move(x: $x, y: $y);
                }
            }
        }
        
        // Return a null if no valid moves are found
        return null;
    }

    /**
     * Check if two X and Y coordinates have a diagonal intersection.
     *
     * @param int $x1 First move X-coordinate.
     * @param int $y1 First move Y-coordinate.
     * @param int $x2 Second move X-coordinate.
     * @param int $y2 Second move Y-coordinate.
     *
     * @return bool Do the first and second move intersect diagonally, true or false.
     */
    #[\NoDiscard]
    private function isDiagonal(int $x1, int $y1, int $x2, int $y2): bool
    {
        return (abs($x1 - $x2) === abs($y1 - $y2));
    }

    /**
     * Add the next queen piece, update the board accordingly.
     *
     * @param int $posX X-coordinate of this next queen piece on the board.
     * @param int $posY Y-coordinate of this next queen piece on the board.
     *
     * @return Board This board updated with the added queen piece.
     */
    public function addQueen(int $posX, int $posY): Board
    {
        if ($posX < 0 || $posY < 0) {
            throw new \ValueError('position must be a positive number');
        }

        if ($posX > $this->size-1 || $posY > $this->size-1) {
            throw new \ValueError('position cannot be larger than the board size');
        }
        
        // Update the queen piece coordinates
        $this->posX = $posX;
        $this->posY = $posY;
        
        // Add the queen piece to the board
        $this->board[$posY][$posX] = 1;
        
        // Update the valid moves map for the new queen piece
        for ($y = 0; $y < count($this->validMoves); $y++) {
            for ($x = 0; $x < count($this->validMoves[$y]); $x++) {
                // Ignore already invalid moves
                if ($this->validMoves[$y][$x] === 0) {
                    continue;
                }
                
                // Mark horizontal, vertical and diagonal moves as invalid
                if ($x === $posX
                    || $y === $posY
                    || $this->isDiagonal(x1: $posX, y1: $posY, x2: $x, y2: $y)
                ) {
                    $this->validMoves[$y][$x] = 0;
                }
            }
        }
        
        return $this;
    }
}
