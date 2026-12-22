<?php

declare(strict_types=1);

namespace Queens\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Queens\Board\Board;
use Queens\Board\StateManager;

final class StateManagerTest extends TestCase
{
    #[Test]
    public function addBoard(): void
    {
        $stateManager = new StateManager();
        $board = new Board(7);

        $stateManager->addBoard($board);
        $this->assertSame($stateManager->getBoard(), $board);
    }

    #[Test]
    public function revertState(): void
    {
        $stateManager = new StateManager();
        $board1 = new Board(size: 6);
        $board2 = new Board(size: 7);

        $stateManager->addBoard($board1)->addBoard($board2);
        $this->assertEquals($board2, $stateManager->getBoard());

        $stateManager->revertState();
        $this->assertEquals($board1, $stateManager->getBoard());
    }

    #[Test]
    public function cloneBoard(): void
    {
        $stateManager = new StateManager();
        $board = new Board(size: 6);

        $stateManager->addBoard($board);

        $this->assertNotSame($board, $stateManager->cloneBoard());
    }

    #[Test]
    public function countStates(): void
    {
        $stateManager = new StateManager();
        $board1 = new Board(size: 6);
        $board2 = new Board(size: 7);
        $board3 = new Board(size: 8);

        $stateManager->addBoard(board: $board1)
            ->addBoard(board: $board2)
            ->addBoard(board: $board3);

        $this->assertEquals(3, $stateManager->countStates());
    }
}
