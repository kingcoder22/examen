<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Capacite;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Paiement;
use Bungalows\Prix;
use Bungalows\Saison;
use Bungalows\Sejour;
use Bungalows\ValidateurDates;
use Bungalows\WeekEnd;
use Bungalows\Annulation;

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
    ]);
}

/** Récupère les champs du formulaire. */
function demande(): array
{
    $donnees = Flight::request()->data;

    return [
        'id_bungalow' => (int) $donnees->id_bungalow,
        'nom_client' => trim((string) $donnees->nom_client),
        'email' => trim((string) $donnees->email),
        'arrivee' => (string) $donnees->arrivee,
        'depart' => (string) $donnees->depart,
        'adultes' => (int) $donnees->adultes,
        'enfants' => (int) $donnees->enfants,
    ];
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $lignes = [];
    $detail = [];

    $jour = ValidateurDates::jourDuFormulaire();
    $erreurs = ValidateurDates::verifierDates($saisie['arrivee'], $saisie['depart'], $jour);
    $datesValides = $erreurs === [];

    try {
        if (($err = Sejour::verifierAdultes($saisie['adultes'])) !== null) {
            $erreurs[] = $err;
        }

        if ($datesValides) {
            if (($err = Sejour::verifierDuree($saisie['arrivee'], $saisie['depart'])) !== null) {
                $erreurs[] = $err;
            }
            $minimal = Sejour::verifierSejourMinimal($saisie['arrivee'], $saisie['depart']);
            if ($minimal !== []) {
                $erreurs = array_merge($erreurs, $minimal);
            }
        }

        // capacité + prix de base du bungalow
        $stmt = Base::ouvrir()->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = ?');
        $stmt->execute([$saisie['id_bungalow']]);
        $bungalow = $stmt->fetch();

        if ($bungalow === false) {
            $erreurs[] = 'Bungalow introuvable.';
        } elseif (($err = Capacite::verifier($saisie['adultes'], $saisie['enfants'], (int) $bungalow['capacite'])) !== null) {
            $erreurs[] = $err;
        }

        if ($datesValides) {
            $erreurs = array_merge($erreurs, (new Devis())->disponibilite($saisie));
        }

        if ($erreurs === []) {
            // prix par nuit : base × saison% × week-end% / 10 000
            $total = 0;
            foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
                $prix = Prix::nuit((int) $bungalow['prix_base'], $nuit);
                $detail[] = [
                    $nuit . ' (' . Saison::pourcentage($nuit) . ' % × ' . WeekEnd::pourcentage($nuit) . ' %)',
                    $prix,
                ];
                $total += $prix;
            }
            $lignes[] = ['Total des nuits', $total];

            // remise et taxe de séjour
            $paiement = new Paiement();
            $remise = $paiement->getRemiseApplicable($saisie, $jour);
            $lignes[] = ['Remise', sprintf('%s (%d %%)', $remise['type'], $remise['pourcentage'])];
            $lignes[] = ['Taxe de séjour (sur place)', $paiement->getTaxe($saisie)];
        }
    } catch (\Throwable $erreur) {
        $erreurs[] = 'Erreur PHP : ' . $erreur->getMessage()
            . ' (' . $erreur->getFile() . ':' . $erreur->getLine() . ')';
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