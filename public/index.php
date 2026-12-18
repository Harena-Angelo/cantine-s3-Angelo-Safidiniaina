<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

// =========================
// T5 : calcul du montant (R5, R6, R7)
// =========================

function calculerMontant(PDO $pdo, string $menu, int $couverts, string $date_debut, string $date_fin, string $date_jour): int
{
    // Prix d'un couvert pour ce menu.
    $stmt = $pdo->prepare("SELECT prix FROM menus WHERE code = ?");
    $stmt->execute([$menu]);
    $prix = (int) $stmt->fetchColumn();

    // Nombre de jours de la période et nombre de repas.
    $nbJours = intdiv(strtotime($date_fin) - strtotime($date_debut), 86400) + 1;
    $repas = $couverts * $nbJours;

    // Écart en jours entre la date du jour et le premier jour.
    $ecart = intdiv(strtotime($date_debut) - strtotime($date_jour), 86400);

    // R5 : majoration de 10 % si l'écart est de 2 à 4 jours.
    $montant = $repas * $prix;

    if ($ecart >= 2 && $ecart <= 4) {
        $montant = $montant + intdiv($montant * 10, 100);
    }

    // R6 : remise de 10 % à partir de 100 repas.
    if ($repas >= 100) {
        $montant = $montant - intdiv($montant * 10, 100);
    }

    // R7 : arrondi à la centaine supérieure.
    return intdiv($montant + 99, 100) * 100;
}

// =========================
// POST /reserver
// =========================

Flight::route('POST /reserver', function () {

    // 1. Récupérer les données du formulaire
    $donnees = Flight::request()->data->getData();

    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $date_debut = $donnees['date_debut'] ?? '';
    $date_fin = $donnees['date_fin'] ?? '';
    $date_jour = $donnees['date_jour'] ?? '2026-03-02';

    // 2. Connexion à la base de données
    $pdo = Database::connexion();

    // 3. Initialiser les messages
    $message = '';
    $type = 'succes';
    $erreurs = [];

    // =========================
    // R1 : Saisies correctes
    // =========================

    $client = trim($client);

    if (mb_strlen($client, 'UTF-8') < 1 || mb_strlen($client, 'UTF-8') > 40) {
        $erreurs[] = "R1 : le nom du client doit contenir entre 1 et 40 caractères.";
    }

    if (count($erreurs) === 0) {

        if (
            filter_var($couverts, FILTER_VALIDATE_INT) === false
            || (int)$couverts < 1
            || (int)$couverts > 50
        ) {
            $erreurs[] = "R1 : le nombre de couverts doit être un entier entre 1 et 50.";
        }
    }

    if (count($erreurs) === 0) {

        $stmtMenu = $pdo->prepare(
            "SELECT COUNT(*) FROM menus WHERE code = ?"
        );

        $stmtMenu->execute([$menu]);

        if ($stmtMenu->fetchColumn() == 0) {
            $erreurs[] = "R1 : le menu sélectionné n'existe pas.";
        }
    }

    // =========================
    // R2 : Dates correctes
    // =========================

    $dateValide = function ($date) {

        $objetDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $objetDate !== false
            && $objetDate->format('Y-m-d') === $date;
    };

    if (count($erreurs) === 0) {

        if (!$dateValide($date_debut)) {

            $erreurs[] = "R2 : la date de début est invalide.";

        } elseif (!$dateValide($date_fin)) {

            $erreurs[] = "R2 : la date de fin est invalide.";

        } else {

            if ($date_fin < $date_debut) {

                $erreurs[] = "R2 : la date de fin ne peut pas être avant la date de début.";

            } else {

                $debut = new DateTimeImmutable($date_debut);
                $fin = new DateTimeImmutable($date_fin);

                $duree = $debut->diff($fin)->days + 1;

                if ($duree > 5) {
                    $erreurs[] = "R2 : la durée de réservation ne doit pas dépasser 5 jours.";
                }
            }
        }
    }

    // =========================
    // R3 : Délai de préparation
    // =========================

    if (count($erreurs) === 0) {

        $ecart = (int) (new DateTimeImmutable($date_jour))
            ->diff(new DateTimeImmutable($date_debut))
            ->format('%r%a');

        if ($ecart < 2) {
            $erreurs[] = "R3 : le premier jour doit tomber au moins 2 jours après la date du jour.";
        }
    }

    // =========================
    // R4 : Disponibilité
    // =========================

    if (count($erreurs) === 0) {

        $capacite = 120;

        $stmtJour = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );

        $jour = new DateTimeImmutable($date_debut);
        $dernierJour = new DateTimeImmutable($date_fin);

        while ($jour <= $dernierJour) {

            $stmtJour->execute([':jour' => $jour->format('Y-m-d')]);

            $dejaReserves = (int) $stmtJour->fetchColumn();

            if ($dejaReserves + (int) $couverts > $capacite) {

                $erreurs[] = "R4 : plus assez de places le " . $jour->format('Y-m-d')
                    . " (" . $dejaReserves . " couverts déjà réservés, maximum " . $capacite . " par jour).";

                break;
            }

            $jour = $jour->modify('+1 day');
        }
    }

    // =========================
    // 3. Enregistrement
    // =========================

    if (count($erreurs) > 0) {

        $message = $erreurs[0];
        $type = 'erreur';

    } else {

        $montant = calculerMontant($pdo, $menu, (int)$couverts, $date_debut, $date_fin, $date_jour);

        try {

            $sql = "INSERT INTO reservations
                    (client, menu, couverts, date_debut,
                     date_fin, montant, statut, date_reservation)
                    VALUES
                    (:client, :menu, :couverts, :date_debut,
                     :date_fin, :montant, 'confirmee', :date_reservation)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':client' => trim($client),
                ':menu' => $menu,
                ':couverts' => (int)$couverts,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':montant' => $montant,
                ':date_reservation' => $date_jour
            ]);

            $message = "Réservation enregistrée avec succès ! Montant : " . number_format($montant, 0, ',', ' ') . " Ar";

        } catch (Throwable $e) {

            $message = "Erreur lors de l'enregistrement : " . $e->getMessage();
            $type = 'erreur';
        }
    }

    // =========================
    // 4. Récupérer les données
    // =========================

    $reservations = $pdo->query(
        "SELECT * FROM reservations ORDER BY date_debut, id"
    )->fetchAll();

    $menus = $pdo->query(
        "SELECT code, libelle, prix FROM menus ORDER BY prix"
    )->fetchAll();

    // =========================
    // 5. Afficher la page
    // =========================

    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => $message,
        'type' => $type,
        'saisie' => $donnees,
        'dateJour' => $date_jour
    ]);

});

// =========================
// R8 : Annulation d'une réservation
// =========================

Flight::route('POST /annuler/@id', function ($id) {

    // 1. Récupérer la date du jour
    $donnees = Flight::request()->data->getData();
    $date_jour = $donnees['date_jour'] ?? '';

    // 2. Connexion à la base de données
    $pdo = Database::connexion();

    $message = '';
    $type = 'erreur';

    // 3. Vérifier si la réservation existe
    $stmt = $pdo->prepare(
        "SELECT * FROM reservations WHERE id = ?"
    );

    $stmt->execute([$id]);

    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservation) {

        $message = "R8 : réservation introuvable.";

    } elseif ($reservation['statut'] !== 'confirmee') {

        // 4. Vérifier si elle est déjà annulée
        $message = "R8 : cette réservation est déjà annulée.";

    } else {

        // 5. Vérifier la date du jour
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $date_jour);
        $erreursDate = DateTimeImmutable::getLastErrors();

        if (
            $date === false
            || ($erreursDate !== false &&
                ($erreursDate['warning_count'] > 0 || $erreursDate['error_count'] > 0))
            || $date->format('Y-m-d') !== $date_jour
        ) {

            $message = "R8 : date du jour invalide.";

        } else {

            // 6. Récupérer la date de début
            $debut = new DateTimeImmutable($reservation['date_debut']);

            // 7. Refuser si la réservation a déjà commencé
            if ($debut < $date) {

                $message = "R8 : cette réservation a déjà commencé.";

            } else {

                // 8. Calculer le nombre de jours restants
                $joursRestants = $date->diff($debut)->days;

                // 9. Calculer le remboursement
                $montant = (int) $reservation['montant'];

                if ($joursRestants >= 7) {

                    $remboursement = $montant;

                } elseif ($joursRestants >= 3) {

                    $remboursement = (int) ($montant * 50 / 100);

                } else {

                    $remboursement = 0;
                }

                // 10. Enregistrer l'annulation
                $stmt = $pdo->prepare(
                    "UPDATE reservations
                     SET statut = 'annulee',
                         date_annulation = ?,
                         remboursement = ?
                     WHERE id = ?"
                );

                $stmt->execute([
                    $date_jour,
                    $remboursement,
                    $id
                ]);

                $message = "Réservation annulée. Remboursement : "
                    . number_format($remboursement, 0, ',', ' ')
                    . " Ar.";

                $type = 'succes';
            }
        }
    }

    // 11. Récupérer les données
    $reservations = $pdo->query(
        "SELECT * FROM reservations ORDER BY date_debut, id"
    )->fetchAll();

    $menus = $pdo->query(
        "SELECT code, libelle, prix FROM menus ORDER BY prix"
    )->fetchAll();

    // 12. Afficher la page
    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $date_jour
    ]);

});

Flight::start();
