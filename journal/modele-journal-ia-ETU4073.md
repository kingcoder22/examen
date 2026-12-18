# Journal d'usage de l'IA individuel

**Nom et prénom :** RAHOLISON Rayan
**Numéro étudiant :** ETU4073
**Binôme avec :** Alan RADRIAMIRADO (ETU3954)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h04 | Claude Sonnet 5.5 | Expliquer la règle de chevauchement de deux séjours (R2) | À compléter | À compléter | À compléter | |
| 2 | 11h17 | Claude Sonnet 5.5 | Validation des dates (R1) : vraies dates, arrivée pas dans le passé, départ strictement après l'arrivée | Modifiée : la 1re version comparait à `date()` au lieu de la date simulée du projet, corrigée ensuite ; faute `createFormat` signalée dans mon code | À compléter | À compléter | `8b7c677` (à vérifier) |
| 3 | 12h41 | Claude Sonnet 5.5 | Contrôle de capacité (R3) : adultes + enfants/2 arrondi au supérieur | Modifiée : fonctions avec namespace non chargées par l'autoload, transformées en classe `Capacite` statique | À compléter | À compléter | |
| 4 | 13h01 | Claude Sonnet 5.5 | Durée maximale de 30 nuits et au moins un adulte (R4), classe `Sejour` | À compléter | À compléter | À compléter | |
| 5 | 13h52 | Claude Sonnet 5.5 | Relecture de ma classe `Saison` (haute 150 %, moyenne 120 %, basse 100 %) | Modifiée : borne `12-15` au lieu de `09-15`, condition du passage d'année jamais vraie, méthode non statique | À compléter | À compléter | |
| 6 | 14h08 | Claude Sonnet 5.5 | Relecture de `Devis::disponibilite` | Corrections gardées : condition de chevauchement, filtre `CONFIRMEE`, requêtes préparées. Réorganisation complète de `Devis` : rejetée (un fichier par règle conservé) | À compléter | À compléter | |
| 7 | 14h14 | Claude Sonnet 5.5 | Majoration week-end et prix d'une nuit (`WeekEnd`, `Prix`, arrondi en entiers) | À compléter | À compléter | À compléter | |
| 8 | 14h39 | Claude Sonnet 5.5 | Comprendre pourquoi mon `index.php` ne se chargeait pas (plusieurs versions collées les unes dans les autres) | À compléter | À compléter | À compléter | |
| 9 | 14h56 | Claude Sonnet 5.5 | Expliquer la colonne `net` du schéma | Modifiée : le code de l'IA utilisait `prix_nuit`, alors que ma table a `prix_base` | À compléter | À compléter | |
| 10 | 15h41 | Claude Sonnet 5.5 | Fonction d'annulation (pénalité, remboursement, reste dû) puis route `POST /annuler/@id` | Modifiée : j'ai demandé à garder mes `if` au lieu du tableau de seuils | À compléter | À compléter | |
| 11 | 11h04 à 16h27 | Claude Sonnet 5.5 | Aide ponctuelle : installation de Composer, commandes Git (push sur `dev`, heures de commit, hash, tags), compréhension de R14 | À compléter | À compléter | À compléter | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : À compléter (faits : elle a supposé une colonne `prix_nuit` alors que ma table a `prix_base`, et elle a proposé de tout regrouper dans `Devis` alors que j'avais un fichier par règle).
2. Une chose comprise grâce à elle : À compléter.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : À compléter.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.