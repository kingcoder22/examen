<?php
declare(strict_types=1);

namespace Bungalows;

final class Sejour
{
    public const NUITS_MAX = 30;

    public static function verifierDuree(string $arrivee, string $depart): ?string
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > self::NUITS_MAX) {
            return "Un séjour dure " . self::NUITS_MAX . " nuits au plus ($nuits demandées).";
        }
        return null;
    }

    public static function verifierAdultes(int $adultes): ?string
    {
        if ($adultes < 1) {
            return 'Il faut au moins un adulte.';
        }
        return null;
    }
}