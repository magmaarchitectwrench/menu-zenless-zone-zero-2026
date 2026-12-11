<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '67yj-b218a9';
    private const SCORES = ["core" => 6, "utils" => 9, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// z43a-2fc3
