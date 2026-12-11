<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '67yj-b218a9';
    private const SCORES = ["core" => 6, "utils" => 3, "misc" => 6];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// x84y-c422
