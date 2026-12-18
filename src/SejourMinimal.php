<?php
declare(strict_types=1);

namespace Bungalows;

final class SejourMinimal
{
    private const PERIODE_NOEL = ['debut' => '12-24', 'fin' => '01-01'];
    private const NUITS_MINIMALES = [
        'noel' => 5,
        'haute_saison' => 3,
        'autres_periodes' => 1,
    ];

    public static function verifierSejourMinimal(string $arrivee, string $depart): array
    {
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return ['Une date saisie est invalide.'];
        }

        $nuits = Dates::nuits($arrivee, $depart);
        $periodeNoel = false;
        $hauteSaison = false;

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5);
            if (self::dateDansPeriode(
                $moisJour,
                self::PERIODE_NOEL['debut'],
                self::PERIODE_NOEL['fin']
            )) {
                $periodeNoel = true;
            }
            if (Saison::pourcentage($nuit) === 150) {
                $hauteSaison = true;
            }
        }

        $cleMinimum = $periodeNoel
            ? 'noel'
            : ($hauteSaison ? 'haute_saison' : 'autres_periodes');
        $minimum = self::NUITS_MINIMALES[$cleMinimum];

        if (count($nuits) < $minimum) {
            return ["Le séjour doit durer au moins $minimum nuit(s) pour cette période."];
        }

        return [];
    }

    private static function dateDansPeriode(string $date, string $debut, string $fin): bool
    {
        if ($debut <= $fin) {
            return $date >= $debut && $date <= $fin;
        }

        return $date >= $debut || $date <= $fin;
    }
}
