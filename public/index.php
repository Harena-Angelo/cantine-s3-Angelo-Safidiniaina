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
    
    // 2. Se connecter à la base de données
    $pdo = Database::connexion();
    
    // 3. Enregistrer la réservation
    $message = '';
    $type = 'succes';
    
    try {
        
        $sql = "INSERT INTO reservations
                (client, menu, couverts, date_debut,
                 date_fin, montant, date_reservation)
                VALUES
                (:client, :menu, :couverts, :date_debut,
                 :date_fin, 0, :date_reservation)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':client' => $client,
    ':menu' => $menu,
    ':couverts' => $couverts,
    ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':date_reservation' => $date_jour
        ]);

        $message = "Réservation enregistrée avec succès !";

    } catch (Throwable $e) {
        
        $message = "Erreur lors de l'enregistrement : " . $e->getMessage();
        $type = 'erreur';
        
        }
        
        // 4. Récupérer les réservations et les menus
        $reservations = $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
    )->fetchAll();

    $menus = $pdo->query(
        'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll();

    // 5. Réafficher la page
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