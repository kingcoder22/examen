<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public static function pourcentage(string $date): int
    {
        $d = Dates::lire($date);
        if ($d === null) {
            throw new \InvalidArgumentException("Date invalide : $date");
        }

        $md = $d->format('m-d');

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }

        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }

        return 100;
    }
}