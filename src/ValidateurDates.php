<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidateurDates
{
    public static function jourDuFormulaire(): string
    {
        $donnees = \Flight::request()->data;
        $jour = (string) (
            $donnees->jour
            ?? \Flight::request()->query->jour
            ?? ''
        );

        return $jour !== '' ? $jour : date('Y-m-d');
    }

    public static function verifierDates(string $arrivee, string $depart, string $jour): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        $dateDuJour = Dates::lire($jour);

        if ($dateArrivee === null || $dateDepart === null || $dateDuJour === null) {
            return ['Une date saisie est invalide.'];
        }

        $erreurs = [];
        if ($dateArrivee < $dateDuJour) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }
        if ($dateDepart <= $dateArrivee) {
            $erreurs[] = 'La date de départ doit être après l’arrivée.';
        }

        return $erreurs;
    }
}
