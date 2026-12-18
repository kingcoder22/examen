<?php
declare(strict_types=1);

namespace Bungalows;

final class WeekEnd
{
    public static function pourcentage(string $nuit): int
    {
        $d = Dates::lire($nuit);
        if ($d === null) {
            throw new \InvalidArgumentException("Date invalide : $nuit");
        }

        $jour = (int) $d->format('N'); // 1 = lundi ... 5 = vendredi, 6 = samedi, 7 = dimanche
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }
}