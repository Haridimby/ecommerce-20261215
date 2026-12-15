
<?php

namespace app\Controllers;

use app\models\Categorie;
use Flight;

class CategorieController
{
    public function page($vue, $donnees = [])
    {
        $categorie = new Categorie();
        $categories = $categorie->liste_categories();

        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout');
    }
}
