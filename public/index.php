<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});

function dateValide(String $s): bool{
    $date = DateTime::createFromFormat('Y-m-d', $s);
    return $date !==false && $date->format('Y-m-d') === $s;
}
Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
function verifierDate(string $arrivee, string $depart, stFlight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});ring $jour): ?string
{
    if (!dateValide($arrivee)) return "La date d'arrivée n'est pas valide";
    if (!dateValide($depart))  return "La date de départ n'est pas valide";

    if ($arrivee < $jour)    return "La date d'arrivée ne peut pas être dans le passé";
    if ($depart <= $arrivee) return "La date de départ doit être strictement après l'arrivée";

    
    return null;

}Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus

Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verFlight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});ifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);
Flight::route('POST /devis', function (): void {
    $saisie = demande();Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
    try {
        $refus = (new Devis())->disponibilite($saisie);
    } catch (\Throwable $erreur) {
        $refus = [
            'Erreur PHP : ' . $erreur->getMessage()
            . ' (' . $erreur->getFile() . ':' . $erreur->getLine() . ')',
        ];
    }

    page([Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
        'saisie' => $saisie,
        'resultat' => [Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
            'erreurs' => $erreurs,
            'lignes' => [],Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});Flight::route('POST /devis', function () {
    $saisie = demande();
    $erreurs = verifierDates($saisie['arrivee'], $saisie['depart'], jourDuFormulaire());
    // R2, R3... : $erreurs = array_merge($erreurs, ...);

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
    ]);
});
            'erreurs' => $refus,
            'lignes' => $refus === [] ? [['Résultat', 'Demande acceptable']] : [],
            'reservable' => false,
        ],
    ]);
});

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation
Flight::start();
