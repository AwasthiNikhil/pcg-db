<?php

namespace App\Support;

// Mirrors src/scoring.js in the game client. The client computes a level's
// score; the server only checks it is possible for that level.
class Scoring
{
    public const CLEAR = 100;
    public const PER_COIN = 25;
    public const PER_KILL = 30;
    public const PER_SECOND = 10;
    public const PER_COMBO = 25;
    public const PERFECT = 100;
    public const LEVEL_STEP = 0.1;   // each level is worth 10% more than the last
    // patrollers 3, turrets 2, bats 3, chasers 2, droppers 4, mimics 2, phantoms 2
    public const MAX_ENEMIES = 18;

    public static function multiplier(int $level): float
    {
        return 1 + self::LEVEL_STEP * ($level - 1);
    }

    // The best score a level could give: every coin, every enemy, a full clock
    // and one combo through all of them.
    public static function max(int $level): int
    {
        $coins = 3 + $level;
        $seconds = 30 + 2 * ($level - 1);
        $base = self::CLEAR + $coins * self::PER_COIN + self::MAX_ENEMIES * self::PER_KILL
            + $seconds * self::PER_SECOND + ($coins + self::MAX_ENEMIES) * self::PER_COMBO + self::PERFECT;

        return (int) ceil($base * self::multiplier($level));
    }
}
