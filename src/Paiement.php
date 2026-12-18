<?php
declare(strict_types=1);

namespace Bungalows;

final class Paiement
{
    private const NOMBRE_NUITS = [7, 14];
    private const POURCENTAGE_REMISE = [10, 15];

    private const SEJOURS_FIDELITE = [
        2 => 5,
        5 => 8,
    ];
    private const TAXE_SEJOUR = 2000;
    private const NUITS_TAXABLES = 7;
    private const POURCENTAGE_ACOMPTE = 30;
    private const DELAI_ACOMPTE_JOURS = 7;
    private const ARRONDI_ACOMPTE = 1000;

    public function getRemiseNuits(array $reservation): int
    {
        $nombreNuits = Dates::ecartJours(
            $reservation['arrivee'],
            $reservation['depart']
        );

        $remise = 0;
        foreach (self::NOMBRE_NUITS as $index => $seuil) {
            if ($nombreNuits >= $seuil) {
                $remise = self::POURCENTAGE_REMISE[$index];
            }
        }

        return $remise;
    }

    public function getRemiseFidelite(array $reservation, string $jour): int
    {
        foreach (Dates::nuits($reservation['arrivee'], $reservation['depart']) as $nuit) {
            if (Saison::pourcentage($nuit) === 150) {
                return 0;
            }
        }

        $db = Base::ouvrir();
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE UPPER(TRIM(email)) = UPPER(TRIM(:email))
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $requete->execute([
            'email' => $reservation['email'],
            'jour' => $jour,
        ]);
        $sejoursTermines = (int) $requete->fetchColumn();
        $remises = 0;
        foreach (self::SEJOURS_FIDELITE as $sejours => $remise) {
            if ($sejoursTermines >= $sejours) {
                $remises = $remise;
            }
        }

        return $remises;
    }

    public function getRemiseApplicable(array $reservation, string $jour): array
    {
        $remiseNuits = $this->getRemiseNuits($reservation);
        $remiseFidelite = $this->getRemiseFidelite($reservation, $jour);

        if ($remiseNuits === 0 && $remiseFidelite === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0];
        }
        if ($remiseNuits >= $remiseFidelite) {
            return ['type' => 'longue durée', 'pourcentage' => $remiseNuits];
        }

        return ['type' => 'fidélité', 'pourcentage' => $remiseFidelite];
    }

    public function appliquerRemise(array $reservation, int $sousTotal, string $jour): array
    {
        $remise = $this->getRemiseApplicable($reservation, $jour);
        $montant = intdiv(
            $sousTotal * $remise['pourcentage'] + 50,
            100
        );

        return $remise + ['montant' => $montant];
    }

    public function getTaxe(array $reservation): int
    {
        $nombreNuits = Dates::ecartJours(
            $reservation['arrivee'],
            $reservation['depart']
        );
        $nuitsTaxables = max(0, min($nombreNuits, self::NUITS_TAXABLES));

        return $reservation['adultes'] * $nuitsTaxables * self::TAXE_SEJOUR;
    }

    public function getAcompte(array $reservation, int $net, string $jour): int
    {
        if ($net <= 0) {
            return 0;
        }

        $joursAvantArrivee = Dates::ecartJours($jour, $reservation['arrivee']);
        if ($joursAvantArrivee < self::DELAI_ACOMPTE_JOURS) {
            return $net;
        }

        $milliers = intdiv(
            $net * self::POURCENTAGE_ACOMPTE + (self::ARRONDI_ACOMPTE * 100 - 1),
            self::ARRONDI_ACOMPTE * 100
        );
        $acompteArrondi = $milliers * self::ARRONDI_ACOMPTE;

        return min($acompteArrondi, $net);
    }
}
