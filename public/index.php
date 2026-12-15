<?php
use app\models\Categorie;
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', ['categories' => $donnees['categories'] ?? []], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}

Flight::route('/', function (): void {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();
