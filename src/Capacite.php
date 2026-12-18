<?php
declare(strict_types=1);
final class Capacite{
    function placesNecessaires(int $adultes, int $enfants): int
{
    return $adultes + intdiv($enfants + 1, 2);
}

function verifierCapacite(int $adultes, int $enfants, int $capacite): ?string
{
    $places = placesNecessaires($adultes, $enfants);
    if ($places > $capacite) {
        return "Capacité dépassée : $places place(s) nécessaire(s) pour une capacité de $capacite.";
    }
    return null;
}
}
