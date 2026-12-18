# Notes du binôme

**Binôme :** Alan RANDRIAMIRADO (personne A, kingcoder22) et Rayan RAHOLISON (personne B)  
**Groupe / classe :** p18/A

## Répartition du travail

| Niveau | Personne A : kingcoder22 | Personne B : Rayan |
|---|---|---|
| 1 | Disponibilité (R2, contribution partagée) | Validation (R1, R3, R4) |
| 2 | Séjour minimal et paiement (R7 à R12) | Saisons et week-end (R5, R6) |
| 3 | Réservation sûre (R15) | Annulation (R13, R14) |

Répartition établie à partir des commits : A a notamment fait `84f1488`, `e2d1cd5`, `7e069d3` et `7b8dd73`. B a fait `8b7c677`, `14549d7`, `c3ef153`, `8ceba96` et `5c08a71` (R13-R14). R2 apparaît dans les commits des deux personnes.

## Architecture choisie

- `Base` : ouvre la connexion SQLite.
- `Dates` et `ValidateurDates` : lisent et contrôlent les dates.
- `Capacite` et `Sejour` : contrôlent les personnes et la durée.
- `SejourMinimal` : contrôle la durée minimale selon la période.
- `Devis` : vérifie les réservations et fermetures qui chevauchent.
- `Saison`, `WeekEnd` et `Prix` : calculent le prix des nuits.
- `Paiement` : calcule les remises, la taxe et l'acompte.
- `Annulation` : calcule le palier, la pénalité, le remboursement et le reste dû (R13-R14).
- `RechercheDisponibilite` : cherche une arrivée libre pour une durée donnée dans l'année.
- `Reservation` : vérifie la disponibilité dans une transaction SQLite, puis enregistre la réservation.

## Cas limites repérés

| Exigence | Cas limite | Décision | Comment vérifier |
|---|---|---|---|
| R2 | Arrivée le jour du départ d'une réservation | Acceptée : les périodes ne se chevauchent pas | Tester deux séjours consécutifs |
| R2 | Une seule nuit commune avec une réservation | Refusée | Décaler l'arrivée d'un jour dans un séjour occupé |
| R3 | Départ égal à l'arrivée | Refusé | Saisir les deux mêmes dates |
| R4 | Deux adultes et cinq enfants dans un bungalow de capacité 4 | Refusé : 5 places nécessaires | Tester la capacité avec le formulaire |
| R7 | Séjour trop court pendant Noël | Refusé : 5 nuits minimum | Tester du 24 au 27 décembre |
| R11 | Séjour de 14 nuits pour deux adultes | Taxe limitée à 7 nuits, soit 28 000 Ar | Comparer le devis à 7 puis 14 nuits |
| R15 | Deux demandes simultanées pour le même bungalow | La seconde doit attendre ou être refusée après le contrôle | Vérifier avec `BEGIN IMMEDIATE` et deux connexions |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---:|---:|
| 14 ou plus / 28 ou plus | 0 % | 0 % |
| 7 à 13 / 14 à 27 | 30 % | 30 % |
| 2 à 6 / 4 à 13 | 70 % | 70 % |
| 0 à 1 / 0 à 3, ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. Il y a chevauchement si `arrivée1 < départ2` et `départ1 > arrivée2`. Les bornes de départ sont exclues.
2. Le bungalow peut être nettoyé et réattribué le jour du départ du client précédent, sans nuit commune.
3. Dans C, la fidélité est applicable mais la remise de longue durée, plus forte, est retenue. Dans E, la fidélité est inapplicable car le séjour comprend une nuit de haute saison.
4. La taxe est plafonnée à 7 nuits : `2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar`.
5. Le 14 juillet est hors haute saison : 13 jours donnent 30 %. Le 15 juillet est en haute saison, les seuils doublent : 13 jours donnent 70 %.
6. `DELETE` effacerait l'historique de la réservation et les informations de paiement, notamment le montant versé et le remboursement.
7. Sans verrou, deux clients peuvent vérifier que le bungalow est libre avant que l'un ou l'autre insère sa réservation. `BEGIN IMMEDIATE` verrouille l'écriture avant le contrôle : la seconde demande contrôle la disponibilité après la première.

## Bogue le plus instructif

- **Symptôme :** la route `/reserver` renvoyait une erreur 500.
- **Cause :** `reserver()` était appelée statiquement alors qu'elle ne l'était pas.
- **Autre problème :** l'insertion omettait des champs obligatoires de la table.
- **Correction :** méthode statique et insertion des montants requis.
- **Leçon :** un `try/catch` dans la méthode ne peut pas intercepter une erreur qui empêche son appel.
