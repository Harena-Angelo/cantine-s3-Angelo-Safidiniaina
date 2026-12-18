# Journal de travail : ETU004945

- **Nom et prénom** : RANDRIANAIVOSOA Safidiniaina
- **Numéro d'étudiant** : ETU004945
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Harena-Angelo/cantine-s3-Angelo-Safidiniaina.git
- **Binôme** : BAKO Nomenjanahary Harena Angelo ETU004962

## Journal des tâches

| Date       | Tâche                                                                                                                           | Hash du commit | Jeux d'essai vérifiés (numéros)                 | Relecture croisée (qui a relu, remarque) |
| ---------- | ------------------------------------------------------------------------------------------------------------------------------- | -------------- | ----------------------------------------------- | ---------------------------------------- |
| 2026-12-18 | T3 : délai de préparation R3 (écart en jours avec `strtotime` et `intdiv`, à partir de la date du jour du formulaire)           | e23d0e8        | N1-15, N1-16, N1-17 (testés dans le navigateur) |                                          |
| 2026-12-18 | T3 : disponibilité R4 (boucle sur chaque jour de la période, réservations `confirmee` seulement, maximum 120 couverts par jour) | e23d0e8        | N1-18 à N1-24 (testés dans le navigateur)       |                                          |
| 2026-12-18 | Relecture croisée du code de A (T1 et T2)                                                                                       | e4f5e74        |                                                 |                                          |
| 2026-12-18 | T5:R5, R6, R7 : fonction de calcul du montant                                                                                   | 085e420        | N2-01 -----N2-09                                |                                          |
| 2026-12-18 | T7:test croiser de nioveau 2                                                                                                    | 085e420        | N2-01 -----N2-09                                |                                          |

### Remarques de relecture sur le code de Angelo

- R1 : le nom n'est pas limité à 40 caractères et les couverts ne sont pas limités à 50 (51 couverts seraient acceptés).
- R2 : la durée maximale de 5 jours n'est pas contrôlée.
- Les messages d'erreur ne commencent pas par « R1 : » ou « R2 : », et `implode($erreurs)` colle plusieurs erreurs sans séparateur. L'énoncé demande que le premier refus s'affiche seul.
- Une erreur « date de début dans le passé » est ajoutée dans R2, alors que l'énoncé ne la prévoit pas.

## Difficultés rencontrées

- **Partir du code de Angelo.** R3 et R4 devaient s'insérer dans son `index.php`. Solution : les contrôler seulement si `$erreurs` est vide, pour respecter l'ordre R1, R2, R3, R4.
- **Réservations annulées.** Elles ne doivent pas compter dans R4. Solution : filtrer sur `statut = 'confirmee'` dans la requête.
- **Rejouer les cas.** Chaque test enregistre une réservation et change la disponibilité. Solution : relancer `php bin/init-db.php` avant chaque cas.

## Apprentissages


