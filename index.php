<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '33mw-f45395';
    private const SCORES = ["core" => 4, "utils" => 6, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// vth5-75e6
