<?php
declare(strict_types=1);

namespace Bungalows;

final class Reservation
{
    public static function reserver(array $saisie): void
    {
        $jour = ValidateurDates::jourDuFormulaire();
        $erreurs = ValidateurDates::verifierDates($saisie['arrivee'], $saisie['depart'], $jour);
        $message = null;
        $lignes = [];
        $transactionOuverte = false;

        try {
            if ($erreurs === []) {
                $db = Base::ouvrir();
                $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = ?');
                $requete->execute([$saisie['id_bungalow']]);
                $prixBase = $requete->fetchColumn();
                if ($prixBase === false) {
                    throw new \RuntimeException('Bungalow introuvable.');
                }

                $sousTotal = 0;
                foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
                    $sousTotal += Prix::nuit((int) $prixBase, $nuit);
                }
                $paiement = new Paiement();
                $remise = $paiement->appliquerRemise($saisie, $sousTotal, $jour);
                $net = $sousTotal - $remise['montant'];
                $taxe = $paiement->getTaxe($saisie);
                $acompte = $paiement->getAcompte($saisie, $net, $jour);

                $db->exec('BEGIN IMMEDIATE');
                $transactionOuverte = true;
                $erreurs = (new Devis())->disponibilite($saisie, $db);

                if ($erreurs === []) {
                    $requete = $db->prepare(
                        "INSERT INTO reservation
                            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                             statut, net, taxe, verse, cree_le)
                         VALUES
                            (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                             'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
                    );
                    $requete->execute($saisie + [
                        'net' => $net,
                        'taxe' => $taxe,
                        'verse' => $acompte,
                        'cree_le' => date('Y-m-d H:i:s'),
                    ]);
                    $db->exec('COMMIT');
                    $transactionOuverte = false;
                    $message = ['type' => 'ok', 'texte' => 'Réservation confirmée.'];
                    $lignes = [['Net', $net], ['Taxe de séjour (sur place)', $taxe], ['Acompte', $acompte]];
                } else {
                    $db->exec('ROLLBACK');
                    $transactionOuverte = false;
                }
            }
        } catch (\Throwable $erreur) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            $erreurs[] = $erreur->getMessage();
        }

        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => $lignes, 'detail' => [], 'reservable' => false],
            'message' => $message ?? ($erreurs ? ['type' => 'erreur', 'texte' => 'Réservation non créée.'] : null),
        ]);
    }
}
