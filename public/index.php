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
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).




// T5 : calcul du montant (R5, R6, R7). Renvoie un entier en Ariary.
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

    // R5 : prix de base, puis majoration express de 10 % si l'écart est de 2 à 4 jours.
    $montant = $repas * $prix;
    if ($ecart >= 2 && $ecart <= 4) {
        $montant = $montant + intdiv($montant * 10, 100);
    }

    // R6 : remise de 10 % à partir de 100 repas (sur le montant après majoration).
    if ($repas >= 100) {
        $montant = $montant - intdiv($montant * 10, 100);
    }

    // R7 : arrondi à la centaine supérieure.
    return intdiv($montant + 99, 100) * 100;
}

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

    // Enlever les espaces au début et à la fin du nom
    $client = trim($client);

    // Vérifier que le nom contient entre 1 et 40 caractères
    if (mb_strlen($client, 'UTF-8') < 1 || mb_strlen($client, 'UTF-8') > 40) {

        $erreurs[] = "R1 : le nom du client doit contenir entre 1 et 40 caractères.";

    }

    // Vérifier le nombre de couverts : entier entre 1 et 50
    if (count($erreurs) === 0) {

        if (
            filter_var($couverts, FILTER_VALIDATE_INT) === false
            || (int)$couverts < 1
            || (int)$couverts > 50
        ) {
            $erreurs[] = "R1 : le nombre de couverts doit être un entier entre 1 et 50.";
        }
    }

    // Vérifier si le menu existe dans la base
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

    // Fonction pour vérifier une date au format AAAA-MM-JJ
    $dateValide = function ($date) {

        $objetDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $objetDate !== false
            && $objetDate->format('Y-m-d') === $date;
    };

    // Vérifier les dates seulement si R1 est valide
    if (count($erreurs) === 0) {

        // Vérifier la date de début
        if (!$dateValide($date_debut)) {

            $erreurs[] = "R2 : la date de début est invalide.";

        }

        // Vérifier la date de fin
        elseif (!$dateValide($date_fin)) {

            $erreurs[] = "R2 : la date de fin est invalide.";

        }

        else {

            // Vérifier que la fin n'est pas avant le début
            if ($date_fin < $date_debut) {

                $erreurs[] = "R2 : la date de fin ne peut pas être avant la date de début.";

            } else {

                // Calculer la durée de la réservation
                $debut = new DateTimeImmutable($date_debut);
                $fin = new DateTimeImmutable($date_fin);

                $duree = $debut->diff($fin)->days + 1;

                // Vérifier que la durée ne dépasse pas 5 jours
                if ($duree > 5) {

                    $erreurs[] = "R2 : la durée de réservation ne doit pas dépasser 5 jours.";

                }
            }
        }
    }


    // R3: delai de preparation 

     if (count($erreurs) === 0) {
        // Écart en jours entre la date du jour (du formulaire) et le premier jour.
        $ecart = (int) (new DateTimeImmutable($date_jour))
            ->diff(new DateTimeImmutable($date_debut))
            ->format('%r%a');
 
        if ($ecart < 2) {
            $erreurs[] = "R3 : le premier jour doit tomber au moins 2 jours après la date du jour.";
        }
    }


    // R4: Dispnibilite 

    if (count($erreurs) === 0) {
        $capacite = 120;   // couverts que la cuisine peut servir par jour
        $stmtJour = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
 
        // On passe en revue chaque jour de la période demandée.
        $jour = new DateTimeImmutable($date_debut);
        $dernierJour = new DateTimeImmutable($date_fin);
 
        while ($jour <= $dernierJour) {
            $stmtJour->execute([':jour' => $jour->format('Y-m-d')]);
            $dejaReserves = (int) $stmtJour->fetchColumn();
 
            // Un seul jour en dépassement suffit pour refuser toute la demande.
            if ($dejaReserves + (int) $couverts > $capacite) {
                $erreurs[] = "R4 : plus assez de places le " . $jour->format('Y-m-d')
                    . " (" . $dejaReserves . " couverts déjà réservés, maximum " . $capacite . " par jour).";
                break;
            }
 
            $jour = $jour->modify('+1 day');   // jour suivant
        }
    }

    // =========================
    // 3. Enregistrement
    // =========================

    if (count($erreurs) > 0) {

        // S'il y a des erreurs, ne pas enregistrer
        $message = implode( $erreurs);
        $type = 'erreur';

    } else {

        // Aucune erreur : calculer le montant (R5, R6, R7) puis enregistrer la réservation
        $montant = calculerMontant($pdo, $menu, (int)$couverts, $date_debut, $date_fin, $date_jour);

        try {

            $sql = "INSERT INTO reservations
                    (client, menu, couverts, date_debut,
                     date_fin, montant, date_reservation)
                    VALUES
                    (:client, :menu, :couverts, :date_debut,
                     :date_fin, :montant, :date_reservation)";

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

Flight::start();