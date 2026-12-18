<?php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Capacite;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Paiement;
use Bungalows\Prix;
use Bungalows\Saison;
use Bungalows\Sejour;
use Bungalows\SejourMinimal;
use Bungalows\ValidateurDates;
use Bungalows\WeekEnd;
use Bungalows\Annulation;
use Bungalows\Reservation;
use Bungalows\RechercheDisponibilite;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/** Affiche la page en ajoutant les données spécifiques à la réponse. */
function page(array $extra = []): void
{
    $db = Base::ouvrir();

    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )->fetchAll(),
        'jour' => ValidateurDates::jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
        'recherche' => [],
        'rechercheMessage' => null,
    ]);
}

/** Récupère les champs du formulaire. */
function demande(): array
{
    $donnees = Flight::request()->data;

    return [
        'id_bungalow' => (int) ($donnees->id_bungalow ?? 0),
        'nom_client' => trim((string) ($donnees->nom_client ?? '')),
        'email' => trim((string) ($donnees->email ?? '')),
        'arrivee' => (string) ($donnees->arrivee ?? ''),
        'depart' => (string) ($donnees->depart ?? ''),
        'adultes' => (int) ($donnees->adultes ?? 0),
        'enfants' => (int) ($donnees->enfants ?? 0),
    ];
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $lignes = [];
    $detail = [];
    $jour = ValidateurDates::jourDuFormulaire();
    $erreurs = ValidateurDates::verifierDates(
        $saisie['arrivee'],
        $saisie['depart'],
        $jour
    );

    if ($erreurs === []) {
        try {
            if (($erreur = Sejour::verifierAdultes($saisie['adultes'])) !== null) {
                $erreurs[] = $erreur;
            }
            if (($erreur = Sejour::verifierDuree($saisie['arrivee'], $saisie['depart'])) !== null) {
                $erreurs[] = $erreur;
            }

            $requete = Base::ouvrir()->prepare(
                'SELECT capacite, prix_base FROM bungalow WHERE id = ?'
            );
            $requete->execute([$saisie['id_bungalow']]);
            $bungalow = $requete->fetch();

            if ($bungalow === false) {
                $erreurs[] = 'Bungalow introuvable.';
            } elseif (($erreur = Capacite::verifier(
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite']
            )) !== null) {
                $erreurs[] = $erreur;
            }

            if ($erreurs === []) {
                $erreurs = array_merge(
                    SejourMinimal::verifierSejourMinimal($saisie['arrivee'], $saisie['depart']),
                    (new Devis())->disponibilite($saisie)
                );
            }

            if ($erreurs === []) {
                $nuits = Dates::nuits($saisie['arrivee'], $saisie['depart']);
                $sousTotal = 0;
                foreach ($nuits as $nuit) {
                    $prixNuit = Prix::nuit((int) $bungalow['prix_base'], $nuit);
                    $detail[] = [
                        $nuit . ' (' . Saison::pourcentage($nuit) . ' % saison × '
                            . WeekEnd::pourcentage($nuit) . ' % week-end)',
                        $prixNuit,
                    ];
                    $sousTotal += $prixNuit;
                }

                $paiement = new Paiement();
                $remise = $paiement->appliquerRemise($saisie, $sousTotal, $jour);
                $net = $sousTotal - $remise['montant'];
                $taxe = $paiement->getTaxe($saisie);
                $total = $net + $taxe;
                $acompte = $paiement->getAcompte($saisie, $net, $jour);

                $lignes = [
                    ['Nombre de nuits', count($nuits) . ' nuit(s)'],
                    ['Sous-total', $sousTotal],
                    ['Remise', sprintf('%s (%d %%)', $remise['type'], $remise['pourcentage'])],
                    ['Montant de la remise', $remise['montant']],
                    ['Net', $net],
                    ['Taxe de séjour (sur place)', $taxe],
                    ['Total', $total],
                    ['Acompte (en ligne)', $acompte],
                ];
            }
        } catch (\Throwable $erreur) {
            $erreurs[] = 'Erreur PHP : ' . $erreur->getMessage()
                . ' (' . $erreur->getFile() . ':' . $erreur->getLine() . ')';
        }
    }

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => false,
        ],
    ]);
});

Flight::route('POST /prochaine-arrivee', function (): void {
    $donnees = Flight::request()->data;
    $recherche = [
        'id_bungalow' => (int) ($donnees->id_bungalow ?? 0),
        'nuits' => (int) ($donnees->nuits ?? 0),
        'date_debut' => (string) ($donnees->date_debut ?? ''),
    ];

    try {
        $date = RechercheDisponibilite::prochaineArrivee(
            $recherche['id_bungalow'],
            $recherche['nuits'],
            $recherche['date_debut']
        );
        $message = $date === null
            ? 'Aucune arrivée libre trouvée dans l’année.'
            : 'Prochaine arrivée libre : ' . $date;
    } catch (\Throwable $erreur) {
        $message = $erreur->getMessage();
    }

    page(['recherche' => $recherche, 'rechercheMessage' => $message]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = ValidateurDates::jourDuFormulaire(); 

    try {
        $db = Base::ouvrir();

        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $stmt->execute([(int) $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            page(['message' => ['type' => 'erreur', 'texte' => 'Réservation introuvable.']]);
            return;
        }

        if ($reservation['statut'] !== 'CONFIRMEE') {
            page(['message' => ['type' => 'erreur', 'texte' => 'Cette réservation est déjà annulée.']]);
            return;
        }

        if (Dates::lire($jour) === null) {
            throw new \InvalidArgumentException('Date d’annulation invalide.');
        }
        if ($jour >= $reservation['depart']) {
            page(['message' => ['type' => 'erreur', 'texte' => 'Le séjour est déjà terminé.']]);
            return;
        }

        $calcul = Annulation::calculer(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $reservation['arrivee'],
            $jour
        );

        $maj = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ?"
        );
        $maj->execute([$calcul['penalite'], $calcul['remboursement'], $jour, (int) $id]);

        $texte = sprintf(
            'Réservation %d annulée. Pénalité : %d Ar, remboursement : %d Ar',
            (int) $id,
            $calcul['penalite'],
            $calcul['remboursement']
        );
        if ($calcul['reste_du'] > 0) {
            $texte .= sprintf(', reste dû : %d Ar', $calcul['reste_du']);
        }

        page(['message' => ['type' => 'ok', 'texte' => $texte . '.']]);
    } catch (\Throwable $erreur) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Erreur : ' . $erreur->getMessage()]]);
    }
});

Flight::start();
Flight::route('POST /reserver', function (): void {
    Reservation::reserver(demande());
});
Flight::start();
