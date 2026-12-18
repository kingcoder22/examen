<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public static function pourcentage(string $arrivee, string $annulation): int
    {
        $ar = Dates::lire($arrivee);
        $an = Dates::lire($annulation);

        if ($ar === null || $an === null) {
            throw new \InvalidArgumentException("Date invalide : $arrivee ou $annulation");
        }

        $ecart = Dates::ecartJours($annulation, $arrivee);

        if ($ecart < 0) {
            throw new \InvalidArgumentException("Annulation impossible après l'arrivée.");
        }
        if (Saison::pourcentage($arrivee) === 150) {
            if ($ecart >= 28) {
                return 0;
            }
            if ($ecart >= 14 && $ecart <= 27) {
                return 30;
            }
            if ($ecart >= 4 && $ecart <= 13) {
                return 70;
            }
            return 100; 
        }
        if ($ecart >= 14) {
            return 0;
        }
        if ($ecart >= 7 && $ecart <= 13) {
            return 30;
        }
        if ($ecart >= 2 && $ecart <= 6) {
            return 70;
        }
        return 100;
    }

    public static function penalite(int $net, string $arrivee, string $annulation): int
    {
        $pct = self::pourcentage($arrivee, $annulation);
        return intdiv(2 * $net * $pct + 100, 200);
    }

    public static function calculer(int $net, int $verse, string $arrivee, string $annulation): array
    {
        $penalite = self::penalite($net, $arrivee, $annulation);

        return [
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}