# Journal de travail : ETU004962

- **Nom et prénom** : BAKO Nomenjanahary Harena Angelo
- **Numéro d'étudiant** : ETU004962
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Harena-Angelo/cantine-s3-Angelo-Safidiniaina.git
- **Binôme** : RANDRIANAIVOSOA Safidiniaina (4945)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:10 | Création du dépôt public et initialisation du projet | 94cf1c3 | Page d'accueil affichée | Safidiniaina a vérifié le clonage du dépôt et le lancement du projet sur son environnement. |
| 2026-12-18 14:05 | T1 : création de la route `POST /reserver` et enregistrement des réservations | 707dbdf | N1-09, N1-17 | Safidiniaina a relu la récupération des données du formulaire et a signalé l'importance d'utiliser `date_jour` plutôt que la date du serveur. |
| 2026-12-18 14:20 | T2 : validation R1 (client, couverts et menu) et R2 (dates et durée) | 5b832ae | N1-01 à N1-08, N1-10, N1-12, N1-13 et N1-14 | Safidiniaina a relu les conditions de validation et a proposé de vérifier également les dates inexistantes. |
| 2026-12-18 15:38 | T2 : correction de la validation des dates inexistantes | c6dce91 | N1-11 | Safidiniaina a vérifié le cas `2026-02-30` et a signalé que cette date devait être refusée avec R2. |
| 2026-12-18 14:42 | T4 : tests croisés du niveau 1 sur le code de Safidiniaina (R3 et R4) | a60291f | N1-15 à N1-24 : vérifications en cours, problème détecté sur N1-22 | J'ai signalé que les réservations annulées ne doivent pas être comptabilisées dans la capacité quotidienne. La vérification de la correction reste à faire. |
| 2026-12-21 14:50 | Finalisation du journal du niveau 1 et préparation de l'étiquette `niveau-1` | À compléter | À compléter après validation des 24 cas | Relecture croisée du journal et vérification des résultats des tests avec Safidiniaina. |
| 2026-12-21 15:10 | T6 : création de la route `POST /annuler/@id` et application de R8 | À compléter | À compléter | Relecture croisée à effectuer avec Safidiniaina sur les conditions d'annulation et de remboursement. |
| 2026-12-21 15:45 | T6 : correction du refus d'annulation d'une réservation déjà commencée | À compléter | N2-17 | Vérification du cas d'une réservation commencée et correction de la condition de refus. |
| 2026-12-21 15:50 | T7 : tests croisés du niveau 2 sur le code de Safidiniaina (R5 à R7) | À compléter | À compléter | Vérification des calculs du montant, de la majoration, de la réduction et de l'arrondi. |
| 2026-12-21 16:05 | T8 : finalisation des journaux, réponses dans `NOTES.md` et préparation de l'étiquette `niveau-2` | À compléter | À compléter après vérification finale | Relecture finale du dépôt, des journaux et des réponses avec Safidiniaina. |

## Difficultés rencontrées

- **Gestion de la date du jour :** Au début, j'avais utilisé la date du serveur. Cette méthode ne respectait pas les données imposées par les jeux d'essai. J'ai donc utilisé le champ `date_jour` transmis par le formulaire.
- **Validation des dates :** J'ai rencontré un problème avec les dates inexistantes comme `2026-02-30`. La vérification du format seule ne suffisait pas. J'ai ajouté une comparaison avec la date reformattée pour détecter ce cas.
- **Vérification de la capacité :** Pendant les tests croisés de R4, le cas des réservations annulées a attiré mon attention. Seules les réservations confirmées doivent participer au calcul de la capacité quotidienne.
- **Travail en binôme :** La relecture du code de Safidiniaina m'a permis d'examiner les règles avec un autre point de vue et de repérer des cas limites.

## Apprentissages

Ce travail m'a permis de mieux comprendre l'organisation d'un projet PHP avec FlightPHP, la récupération des données d'un formulaire et l'utilisation de PDO pour communiquer avec SQLite.

J'ai appris à appliquer les règles métier dans un ordre précis, à contrôler les saisies et à utiliser `DateTimeImmutable` pour travailler avec les dates.

Les tests croisés m'ont également montré l'importance de vérifier le code d'un autre développeur. Un programme peut fonctionner avec des données normales tout en présentant des erreurs dans les cas limites.

Enfin, j'ai compris que le journal de travail permet de suivre l'évolution du projet, tandis que les commits permettent de retrouver précisément les modifications apportées.
