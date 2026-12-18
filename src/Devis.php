<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    public function disponibilite(array $demande, ?PDO $db = null): array
    {
        $requete = ($db ?? Base::ouvrir())->prepare(
            "SELECT
                EXISTS (
                    SELECT 1 FROM reservation
                    WHERE id_bungalow = :id_reservation
                      AND statut = 'CONFIRMEE'
                      AND :arrivee_reservation < depart
                      AND :depart_reservation > arrivee
                ) AS reservation_occupee,
                EXISTS (
                    SELECT 1 FROM fermeture
                    WHERE id_bungalow = :id_fermeture
                      AND :arrivee_fermeture < fin
                      AND :depart_fermeture > debut
                ) AS bungalow_ferme"
        );
        $requete->execute([
            'id_reservation' => $demande['id_bungalow'],
            'arrivee_reservation' => $demande['arrivee'],
            'depart_reservation' => $demande['depart'],
            'id_fermeture' => $demande['id_bungalow'],
            'arrivee_fermeture' => $demande['arrivee'],
            'depart_fermeture' => $demande['depart'],
        ]);
        $disponibilite = $requete->fetch();

        $erreurs = [];
        if ((int) $disponibilite['reservation_occupee'] === 1) {
            $erreurs[] = 'Le bungalow est déjà réservé pour cette période.';
        }
        if ((int) $disponibilite['bungalow_ferme'] === 1) {
            $erreurs[] = 'Le bungalow est fermé pour cette période.';
        }

        return $erreurs;
    }
}
