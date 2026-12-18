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
    // R1 : Validation des saisies
    // =========================

    // Vérifier le nom du client
    if (trim($client) === '') {
        $erreurs[] = "Le nom du client est obligatoire.";
    }

    // Vérifier le nombre de couverts
    if (
        filter_var($couverts, FILTER_VALIDATE_INT) === false
        || (int)$couverts <= 0
    ) {
        $erreurs[] = "Le nombre de couverts doit être un entier positif.";
    }

    // Vérifier si le menu existe dans la base
    $stmtMenu = $pdo->prepare(
        "SELECT COUNT(*) FROM menus WHERE code = ?"
    );

    $stmtMenu->execute([$menu]);

    if ($stmtMenu->fetchColumn() == 0) {
        $erreurs[] = "Le menu sélectionné n'existe pas.";
    }

    // =========================
    // R2 : Validation des dates
    // =========================

    // Fonction pour vérifier une date au format AAAA-MM-JJ
    $dateValide = function ($date) {
        $objetDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $objetDate !== false
            && $objetDate->format('Y-m-d') === $date;
    };

    // Vérifier le format des dates
    if (!$dateValide($date_debut)) {
        $erreurs[] = "La date de début est invalide.";
    }

    if (!$dateValide($date_fin)) {
        $erreurs[] = "La date de fin est invalide.";
    }

    if (!$dateValide($date_jour)) {
        $erreurs[] = "La date de référence est invalide.";
    }

    // Comparer les dates si elles sont valides
    if (
        $dateValide($date_debut)
        && $dateValide($date_fin)
        && $dateValide($date_jour)
    ) {

        // La date de début ne doit pas être dans le passé
        if ($date_debut < $date_jour) {
            $erreurs[] = "La date de début ne peut pas être dans le passé.";
        }

        // La date de fin doit être après ou égale à la date de début
        if ($date_fin < $date_debut) {
            $erreurs[] = "La date de fin doit être supérieure ou égale à la date de début.";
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

        // Aucune erreur : enregistrer la réservation
        try {

            $sql = "INSERT INTO reservations
                    (client, menu, couverts, date_debut,
                     date_fin, montant, date_reservation)
                    VALUES
                    (:client, :menu, :couverts, :date_debut,
                     :date_fin, 0, :date_reservation)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':client' => trim($client),
                ':menu' => $menu,
                ':couverts' => (int)$couverts,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':date_reservation' => $date_jour
            ]);

            $message = "Réservation enregistrée avec succès !";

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
