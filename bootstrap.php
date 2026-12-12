<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = '33mw-f45395';
    private const SCORES = ["core" => 5, "utils" => 1, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 3uvj-b917
