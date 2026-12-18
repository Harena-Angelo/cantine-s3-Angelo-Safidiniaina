# Journal IA : ETU004945

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : RANDRIANAIVOSOA Safidiniaina
- **Numéro d'étudiant** : ETU004945

## Usages de l'IA

| N°  | Date              | Outil  | Demande (résumé)                                                                                                                            | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                                                                                                                                                       | Vérification faite                                                                                                             | Hash du commit |
| --- | ----------------- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------ | -------------- |
| 1   | 2026-12-18  14:30 | Claude | Je donne à Claude le code de Angelo (`index.php` avec T1, R1 et R2) et je demande d'expliquer R3 (délai de 2 jours) en partant de mon code. | **Gardée.** Le calcul de l'écart se fait avec `strtotime` et `intdiv` à partir de la date du jour du formulaire, sans lire l'horloge. Le bloc s'exécute seulement si R1 et R2 n'ont pas d'erreur.Flight::request()->data->getData()`). | ETest dans le navigateur : N1-15 et N1-16 refusés avec R3, N1-17 accepté                                                       | e23d0e8        |
| 2   | 2026-12-18 14:45  | claude | explique l'objectif de   R4 <br>  et les code(120 couverts par jour)                                                                        | Gardée.** Boucle `while` sur chaque jour de la période, variable `$capacite`, requête préparée avec `:jour`. Seules les réservations `confirmee` sont comptées, donc les annulées ne comptent pas.                                     | Test dans le navigateur : N1-18 à N1-24 donnent le résultat attendu                                                            | e23d0e8        |
| 3   | 2026-12-21 15:12  | Claude | Comment écrire un remboursement par paliers en PHP ?                                                                                        | **Rejetée en partie.** La réponse proposait `DELETE FROM reservations`. L'énoncé demande de changer le statut et de garder la ligne. J'ai gardé seulement la structure `if / elseif` avec les bornes 7 et 3.                           | N2-10 à N2-16 : les paliers 100 %, 50 % et 0 % sont corrects ; la ligne reste dans la table (vérifié dans la liste de la page) | 6d9e0b2        |
| 4   | 2026-12-21 15:40  | Claude | Comment obtenir l'écart en jours entre deux dates, avec un signe ?                                                                          | **Gardée après un test.** `diff()->format('%r%a')` donne un nombre négatif quand la seconde date est avant la première. Je l'ai vérifié avant de l'utiliser pour le refus.                                                             | N2-17 : refusé avec R8 (écart négatif)                                                                                         | 0f2b6c8        |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la validation de date (n° 2). Le cas limite N1-11 a montré qu'elle acceptait une date inexistante. Sans ce jeu d'essai, je ne l'aurais pas vu.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les paliers de R8. Pour 3 jours, le remboursement est de 50 % ; pour 2 jours, de 0 %. La borne est `>= 3`.
