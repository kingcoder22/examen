<?php
declare(strict_types=1);

namespace Bungalows;

final class Capacite
{
    public static function placesNecessaires(int $adultes, int $enfants): int
    {
        return $adultes + intdiv($enfants + 1, 2);
    }

    public static function verifier(int $adultes, int $enfants, int $capacite): ?string
    {
        if ($enfants < 0) {
            return 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $places = self::placesNecessaires($adultes, $enfants);
        if ($places > $capacite) {
            return "Capacité dépassée : $places place(s) nécessaire(s) pour une capacité de $capacite.";
        }

        return null;
    }
}
