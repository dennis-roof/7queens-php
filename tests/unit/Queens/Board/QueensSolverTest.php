<?php

declare(strict_types=1);

namespace Queens\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Queens\QueensSolver;
use Queens\Board\Board;
use Queens\Board\StateManager;

final class QueensSolverTest extends TestCase
{
    #[Test]
    public function queens1Solutions(): void
    {
        $queensSolver = new QueensSolver(
            board: new Board(size: 1),
            stateManager: new StateManager()
        );

        $solutions = $queensSolver->findAllSolutions();

        $this->assertEquals(1, count($solutions));
    }

    #[Test]
    public function queens4Solutions(): void
    {
        $queensSolver = new QueensSolver(
            board: new Board(size: 4),
            stateManager: new StateManager()
        );

        $solutions = $queensSolver->findAllSolutions();

        $this->assertEquals(2, count($solutions));
    }

    #[Test]
    public function queens7Solutions(): void
    {
        $queensSolver = new QueensSolver(
            board: new Board(size: 7),
            stateManager: new StateManager()
        );

        $solutions = $queensSolver->findAllSolutions();

        $this->assertEquals(40, count($solutions));
    }

    #[Test]
    public function repeatQueensSolutions(): void
    {
        $queensSolver = new QueensSolver(
            board: new Board(size: 4),
            stateManager: new StateManager()
        );

        $solutions1 = $queensSolver->findAllSolutions();

        $this->assertEquals(2, count($solutions1));

        $solutions2 = $queensSolver->findAllSolutions();

        $this->assertEquals(2, count($solutions2));
    }
}
