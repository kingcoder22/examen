<?php
declare(strict_types=1);

namespace Bungalows;

final class Prix
{
    public static function nuit(int $prixBase, string $date): int
    {
        $prixNumerateur = $prixBase
            * Saison::pourcentage($date)
            * WeekEnd::pourcentage($date);

        return intdiv($prixNumerateur + 5000, 10000);
    }
}
