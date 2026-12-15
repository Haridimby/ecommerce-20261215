
<?php
namespace app\models;

final class Categorie
{
    public function liste_Categories()
    {
        $db = \Flight::db();
        $sql = "SELECT * FROM categorie";
        $stmt = $db->query($sql);

        return $stmt->fetchAll();
    }
}
?>
