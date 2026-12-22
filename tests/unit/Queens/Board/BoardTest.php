<?php

declare(strict_types=1);

namespace Queens\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Queens\Board\Board;
use Queens\Board\Move;

final class BoardTest extends TestCase
{
    #[Test]
    public function getPosX(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(-1, $board->posX);
    }

    #[Test]
    public function getPosY(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(-1, $board->posY);
    }

    #[Test]
    public function getSize(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(7, $board->size);
    }

    #[Test]
    public function getBoard(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(7, count($board->board));
        $this->assertEquals(7, count($board->board[0]));
    }

    #[Test]
    public function getValidMoves(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(7, count($board->validMoves));
        $this->assertEquals(7, count($board->validMoves[0]));
    }

    #[Test]
    public function invalidateMove(): void
    {
        $board = new Board(size: 7);
        $x = 4;
        $y = 2;
        
        $board->invalidateMove(x: $x, y: $y);

        $this->assertEquals(0, $board->validMoves[$y][$x]);
    }

    #[Test]
    public function findValidMove(): void
    {
        $board = new Board(size: 7);

        $this->assertEquals(new Move(x: 0, y: 0), $board->findValidMove());
    }

    public function getMethod(string $name): \ReflectionMethod
    {
        $class = new \ReflectionClass(Board::class);
        $method = $class->getMethod($name);
        return $method;
    }

    #[Test]
    public function isDiagonal(): void
    {
        $isDiagonal = self::getMethod('isDiagonal');
        $board = new Board(size: 7);
        $this->assertTrue($isDiagonal->invokeArgs($board, [4, 4, 2, 2]));
        $this->assertFalse($isDiagonal->invokeArgs($board, [4, 4, 2, 1]));
    }

    #[Test]
    public function addQueen(): void
    {
        $board = new Board(size: 7);
        $x = 4;
        $y = 2;

        $this->assertSame(0, $board->board[$y][$x]);

        $board->addQueen($x, $y);
        
        $this->assertSame(1, $board->board[$y][$x]);
    }
}
