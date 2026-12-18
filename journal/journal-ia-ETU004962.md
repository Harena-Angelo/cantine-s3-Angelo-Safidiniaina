# Journal IA : ETU004962

- **Nom et prénom** : BAKO Nomenjanahary Harena Angelo
- **Numéro d'étudiant** : ETU004962
## Journal des utilisations de l'IA

| Date             | Tâche concernée                               | Outil   | Demande adressée à l'IA                                                                                          | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                                                                                 | Vérification / relecture                                                                      | Hash du commit |
| ---------------- | --------------------------------------------- | ------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | -------------- |
| 2026-12-18 13:10 | T1 : création de la route `POST /reserver`    | ChatGPT | Comment récupérer les données envoyées par le formulaire et les enregistrer dans la base SQLite avec FlightPHP ? | **Gardée et adaptée.** J'ai utilisé la récupération des données POST et une requête préparée PDO pour effectuer l'insertion dans la base de données.             | Vérification de l'affichage du formulaire et de l'enregistrement d'une réservation.           | À confirmer    |
| 2026-12-18 14:05 | T2 : validation R1 (client, couverts et menu) | ChatGPT | Comment contrôler les informations saisies par l'utilisateur selon la règle R1 ?                                 | **Modifiée.** J'ai complété les conditions avec la longueur maximale du nom (40 caractères), la limite de 50 couverts et la vérification de l'existence du menu. | Vérification des cas N1-01 à N1-09, notamment les valeurs limites et les saisies incorrectes. | À confirmer    |
| 2026-12-18 14:20 | T2 : validation R2 (dates et durée)           | ChatGPT | Comment vérifier le format des dates, leur existence et la durée de réservation ?                                | **Gardée et adaptée.** J'ai utilisé `DateTimeImmutable` pour contrôler les dates et calculer la durée, avec une limite de 5 jours inclusifs.                     | Vérification des cas N1-10, N1-12, N1-13 et N1-14.                                            | À confirmer    |
| 2026-12-18 15:38 | T2 : correction de la validation des dates    | ChatGPT | Pourquoi une date comme `2026-02-30` peut-elle être acceptée et comment détecter ce problème ?                   | **Gardée et adaptée.** J'ai ajouté une comparaison entre la date saisie et la date reformattée pour empêcher l'acceptation des dates inexistantes.               | Vérification du cas N1-11 avec une date inexistante.                                          | c6dce91        |
|                  |                                               |         |                                                                                                                  |                                                                                                                                                                  |                                                                                               |                |

## Bilan de l'utilisation de l'IA

L'utilisation de ChatGPT m'a accompagné pendant le développement de la réservation, particulièrement pour comprendre la récupération des données du formulaire, les requêtes préparées PDO et les validations des règles métier.

Les réponses proposées ont été comparées avec l'énoncé du TP avant leur utilisation. Certaines ont été adaptées pour respecter précisément les contraintes, notamment la longueur du nom, le nombre maximal de couverts et la validation des dates.

Pour le T4, les explications m'ont permis de mieux comprendre les conditions de R3 et R4 et de préparer les tests croisés sur le code de mon binôme.

L'IA a donc servi d'outil d'assistance et de compréhension. La vérification du comportement du programme reste effectuée à partir des jeux d'essai du TP.