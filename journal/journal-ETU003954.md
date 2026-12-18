# Journal de bord individuel

**Nom et prénom :** RANDRIAMIRADO Alan Solofoniaina  
**Numéro étudiant :** ETU003954  
**Binôme avec :** RAHOLISON Rayan (ETU004073)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal
- A cause des circonstances de l'autre binome, les taches que je devais accomplir etaient plus que prévu.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h39 | 1 | Disponibilité (R2) : chevauchements et fermetures | `84f1488` | reservation bungalow ylan le 04 mars au 06 chevauchement, reservation bungalow vanille le 01 mars au 08 mars 2027, le bungalow est fermé pour cette periode| Périodes interprétées avec arrivée incluse et départ exclu |
| 2 | 18/12 12h34 | 1 | Correction et centralisation de la validation des dates (R1) | `97f6446` |  | Fonctions regroupées dans `ValidateurDates` |
| 3 | 18/12 13h41 | 2 | Tarification : remises, taxe de séjour et acompte (R8–R12) | `7e069d3` |  les tests dans le fichier tp, mais bizarrement les taxes proposes comme reponse dans le fichier est double| Remises longue durée et fidélité, choix de la remise, taxe et acompte ajoutés dans `Paiement`  |
| 4 | 18/12 14h26 | 2 | Séjour minimal (R7) | `ae3bd10` |test de demande en sejour imposant un sejour minimal, l'app affiche l'erreur du seuil de sejour  | Règle ajoutée dans `SejourMinimal` et appelée par la route du devis |
| 5 | 18/12 15h25 | 3 | Réservation transactionnelle (R15) | `7b8dd73` | Test non indiqué dans le commit | Vérification et insertion protégées par `BEGIN IMMEDIATE` |
| 6 | 18/12 15h57 | Bonus | Déclencheur anti-chevauchement (bonus B) | `fd87589` | Test des deux insertions non indiqué dans le commit | Le déclencheur renvoie `CHEVAUCHEMENT` |
| 7 | 18/12 16h14 | 3 | Corrections R13-R14 et de la route du devis | `46f545e` | Test non indiqué dans le commit | Date d'annulation vérifiée et pénalité de 100 % après l'arrivée |
| 8 | 18/12 16h18 | Bonus | Recherche de la prochaine arrivée libre (bonus A) | `7d5ab08` | Test non indiqué dans le commit | Recherche sur un horizon d'un an |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `14549d7` | le mieux serait des parametres flexibles pas du dur (à mon avis)| |
| 2 | `8ceba96` | excellent utilisation des fonctions utilitaires mais toujours parametres non flexibles| |
| 3 | `5c08a71` | Après l'arrivée, la pénalité doit être de 100 %. | `46f545e` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `534e181` |
| 2 | `niveau-2` | `2e73fe5` |
| 3 | `niveau-3` | `209671c` |
