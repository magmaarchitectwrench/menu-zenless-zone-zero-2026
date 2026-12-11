<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '67yj-b218a9';
    private const SCORES = ["core" => 5, "utils" => 8, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// shrr-fa2a
