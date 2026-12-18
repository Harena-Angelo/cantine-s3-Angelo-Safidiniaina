# Journal de travail : ETU004962

- **Nom et prénom** : BAKO Nomenjanahary Harena Angelo
- **Numéro d'étudiant** : ETU004962
- **Rôle dans le binôme** : A
- **Dépôt** : [https://github.com/Harena-Angelo/cantine-s3-Angelo-Safidiniaina.git](https://github.com/Harena-Angelo/cantine-s3-Angelo-Safidiniaina.git)
- **Binôme** : RANDRIANAIVOSOA Safidiniaina (4945) 

## Journal des tâches

| Date             | Tâche                                                                                             | Hash du commit | Jeux d'essai vérifiés (numéros)                                    | Relecture croisée (qui a relu, remarque)                                                                    |
| ---------------- | ------------------------------------------------------------------------------------------------- | -------------- | ------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------- |
| 2026-12-18 13:10 | Création du dépôt public et initialisation du projet                                              | 94cf1c3        | Page d'accueil affichée                                            | J'ai vérifié le lancement du projet et le clonage du dépôt avec Safidiniaina.                               |
| 2026-12-18 14:05 | T1 : création de la route `POST /reserver` et enregistrement des réservations                     | 707dbdf        | N1-09, N1-17                                                       | J'ai créé la route et vérifié la récupération des données du formulaire avec Safidiniaina.                  |
| 2026-12-18 14:20 | T2 : validation R1 (client, couverts et menu) et R2 (dates et durée)                              | 5b832ae        | N1-01 à N1-08, N1-10, N1-12, N1-13 et N1-14                        | J'ai vérifié les conditions de validation et les dates inexistantes.                                        |
| 2026-12-18 15:38 | T2 : correction de la validation des dates inexistantes                                           | c6dce91        | N1-11                                                              | J'ai corrigé le cas `2026-02-30` pour que cette date soit refusée avec R2.                                  |
| 2026-12-18 15:10 | T4 : tests croisés du niveau 1 sur le code de Safidiniaina (R3 et R4)                             | a60291f        | N1-15 à N1-24 : vérifications en cours, problème détecté sur N1-22 | J'ai signalé que les réservations annulées ne doivent pas être comptabilisées dans la capacité quotidienne. |
| 2026-12-21 15:33 | Finalisation du journal du niveau 1 et préparation de l'étiquette `niveau-1`                      | e4f5e74        | À compléter après validation des 24 cas                            | J'ai vérifié le journal et les résultats des tests avec Safidiniaina.                                       |
| 2026-12-21 15:40 | T6 : création de la route `POST /annuler/@id` et application de R8                                | 3f63bd6        | À compléter                                                        | J'ai vérifié les conditions d'annulation et de remboursement avec Safidiniaina.                             |
| 2026-12-21 16:10 | T6 : correction du refus d'annulation d'une réservation déjà commencée                            | 3f63bd6        | N2-17                                                              | J'ai corrigé la condition de refus pour une réservation déjà commencée.                                     |
| 2026-12-21 16:30 | T7 : tests croisés du niveau 2 sur le code de Safidiniaina (R5 à R7)                              | 5a1319d        | À compléter                                                        | J'ai vérifié les calculs du montant, de la majoration, de la réduction et de l'arrondi.                     |
| 2026-12-21 16:55 | T8 : finalisation des journaux, réponses dans `NOTES.md` et préparation de l'étiquette `niveau-2` |                | À compléter après vérification finale                              | J'ai relu le dépôt, les journaux et les réponses avec Safidiniaina.                                         |

## Difficultés rencontrées

- **Gestion de la date du jour :** Au début, j'avais utilisé la date du serveur. Cette méthode ne respectait pas les données imposées par les jeux d'essai. J'ai donc utilisé le champ `date_jour` transmis par le formulaire.
    
- **Validation des dates :** J'ai rencontré un problème avec les dates inexistantes comme `2026-02-30`. J'ai ajouté une vérification pour détecter ce cas.
    
- **Vérification de la capacité :** Pendant les tests croisés de R4, j'ai remarqué que les réservations annulées ne doivent pas être comptabilisées.
    
- **Travail en binôme :** La relecture du code de Safidiniaina m'a permis de repérer certains problèmes et de mieux comprendre les règles.
    

## Apprentissages

Ce travail m'a permis de mieux comprendre l'organisation d'un projet PHP avec FlightPHP, la récupération des données d'un formulaire et l'utilisation de PDO pour communiquer avec SQLite.

J'ai appris à appliquer les règles métier dans un ordre précis, à contrôler les saisies et à utiliser `DateTimeImmutable` pour travailler avec les dates.

Les tests croisés m'ont également montré l'importance de vérifier le code d'un autre développeur.

Enfin