<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Paiement;
use Bungalows\ValidateurDates;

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
    $jour = ValidateurDates::jourDuFormulaire();
    $erreurs = ValidateurDates::verifierDates(
        $saisie['arrivee'],
        $saisie['depart'],
        $jour
    );
    $resultat = ['erreurs' => $erreurs, 'lignes' => [], 'reservable' => false];

    if ($erreurs === []) {
        try {
            $erreurs = (new Devis())->disponibilite($saisie);
            if ($erreurs === []) {
                $paiement = new Paiement();
                $remise = $paiement->getRemiseApplicable($saisie, $jour);
                $taxe = $paiement->getTaxe($saisie);

                $resultat['lignes'] = [
                    ['Remise', sprintf('%s (%d %%)', $remise['type'], $remise['pourcentage'])],
                    ['Taxe de séjour (sur place)', $taxe],
                ];
            }
        } catch (\Throwable $erreur) {
            $erreurs[] = 'Erreur PHP : ' . $erreur->getMessage()
                . ' (' . $erreur->getFile() . ':' . $erreur->getLine() . ')';
        }
    }

    $resultat['erreurs'] = $erreurs;

    page([
        'saisie' => $saisie,
        'resultat' => $resultat,
    ]);
});

Flight::start();
