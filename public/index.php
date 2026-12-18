<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Capacite.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Paiement;
use Bungalows\Sejour;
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
    $lignes = [];

    if ($erreurs === []) {
        try {
            if (($erreur = Sejour::verifierAdultes($saisie['adultes'])) !== null) {
                $erreurs[] = $erreur;
            }

            if (($erreur = Sejour::verifierDuree($saisie['arrivee'], $saisie['depart'])) !== null) {
                $erreurs[] = $erreur;
            }
            if(($erreur = Sejour::verifierSejourMinimal($saisie['arrivee'], $saisie['depart'])) !== []) {
                $erreurs = array_merge($erreurs, $erreur);
            }
            $requete = Base::ouvrir()->prepare('SELECT capacite FROM bungalow WHERE id = ?');
            $requete->execute([$saisie['id_bungalow']]);
            $capacite = $requete->fetchColumn();

            if ($capacite === false) {
                $erreurs[] = 'Bungalow introuvable.';
            } else {
                $places = (new \Capacite())->placesNecessaires(
                    $saisie['adultes'],
                    $saisie['enfants']
                );
                if ($places > (int) $capacite) {
                    $erreurs[] = "Capacité dépassée : $places place(s) nécessaire(s) pour une capacité de $capacite.";
                }
            }

            if ($erreurs === []) {
                $erreurs = (new Devis())->disponibilite($saisie);
            }

            if ($erreurs === []) {
                $paiement = new Paiement();
                $remise = $paiement->getRemiseApplicable($saisie, $jour);
                $lignes = [
                    ['Remise', sprintf('%s (%d %%)', $remise['type'], $remise['pourcentage'])],
                    ['Taxe de séjour (sur place)', $paiement->getTaxe($saisie)],
                ];
            }
        } catch (\Throwable $erreur) {
            $erreurs[] = 'Erreur PHP : ' . $erreur->getMessage()
                . ' (' . $erreur->getFile() . ':' . $erreur->getLine() . ')';
        }
    }

    page([
        'saisie' => $saisie,
        'resultat' => ['erreurs' => $erreurs, 'lignes' => $lignes, 'reservable' => false],
    ]);
});
Flight::start();
