# Journal d'usage de l'IA individuel

**Nom et prénom :** NOM Prénom
**Numéro étudiant :** ETU0000
**Binôme avec :** NOM Prénom (ETU0000)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | environ 11h et 12 h | chatgpt |expliquer les fonctionnalites flous(penalites, saison...) | gardée |  |  |  |
| 1 | environ 2h à 3h | chatgpt| correction de bugs et erreurs ainsi que d'affichage| modifiée| correction de methode de realisation (bien separer les fichiers, ecrire en mode convenu etc)| test de non regression (verifier que tout est correct apres modifs) | |
| 2 | 2h 30|chatgpt |verification validite fonctionnalite(demander si les regles de gestion sont corrects par rapport au code) | gardée| | | |
| 3 | 3h|chatgpt |conception du fonction traditionnelle pour la reservation | gardée| | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : 
- sur les acomptes  -> il calculait sur le total pas le net
- methode d'arrondi -> l'arrondi n'utilise pas intdiv
2. Une chose comprise grâce à elle : 
- faire une transaction partagée dans une fonction qui appelle une fonction qui ouvre une connexion
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : 
- la logique d'annulation sur les haute saisons

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
