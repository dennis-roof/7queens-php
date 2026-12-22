<?php

declare(strict_types=1);

/**
 * PHP version 8.6+
 *
 * @package Queens\Board\Move
 * @author  Dennis Roof <dennis.roof.it@gmail.com>
 */

namespace Queens\Board;

/**
 * A Move data object containing the Board coordinates of this move
 */
final readonly class Move
{
    public function __construct(
        public int $x,
        public int $y
    ) {}
}
