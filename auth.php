<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '33mw-f45395';
    private const SCORES = ["core" => 1, "utils" => 3, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 6x6x-7a93
