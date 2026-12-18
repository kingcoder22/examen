<?php
declare(strict_types=1);

namespace Bungalows;

final class SejourMinimal
{
    private const intervalledate = [
        '2024-07-01' => '2024-07-31',
        '2024-08-01' => '2024-08-31',
    ];
    private const NOMBRE_NUITS_MINIMUM = [5, 7];

    public static function verifierSejourMinimal(string $arrivee, string $depart): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Une date saisie est invalide.'];
        }

        $erreurs = [];
        $index = 0;
        foreach (self::intervalledate as $debut => $fin) {
            $dateDebut = Dates::lire($debut);
            $dateFin = Dates::lire($fin);
            if (($dateDepart > $dateDebut && $dateDepart < $dateFin) || ($dateArrivee > $dateDebut && $dateArrivee < $dateFin)) {
                $nombreNuits = Dates::ecartJours($arrivee, $depart);
                $seuil = self::NOMBRE_NUITS_MINIMUM[$index];
                
                if ($nombreNuits < $seuil) {
                    $erreurs[] = "Le séjour doit être d'au moins {$seuil} nuits entre le {$debut} et le {$fin}.";
                }
            }
        }

        return $erreurs;
    }
}
?>