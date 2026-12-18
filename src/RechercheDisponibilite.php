<?php
declare(strict_types=1);

namespace Bungalows;

final class RechercheDisponibilite
{
    public static function prochaineArrivee(int $idBungalow, int $nuits, string $debut): ?string
    {
        if (Dates::lire($debut) === null || $nuits < 1 || $nuits > Sejour::NUITS_MAX) {
            throw new \InvalidArgumentException('Date ou nombre de nuits invalide.');
        }

        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT 1 FROM bungalow WHERE id = ?');
        $requete->execute([$idBungalow]);
        if ($requete->fetchColumn() === false) {
            throw new \InvalidArgumentException('Bungalow introuvable.');
        }

        $devis = new Devis();
        for ($jour = 0; $jour < 365; $jour++) {
            $arrivee = Dates::ajouter($debut, $jour);
            $depart = Dates::ajouter($arrivee, $nuits);
            if ($devis->disponibilite([
                'id_bungalow' => $idBungalow,
                'arrivee' => $arrivee,
                'depart' => $depart,
            ], $db) === []) {
                return $arrivee;
            }
        }

        return null;
    }
}
