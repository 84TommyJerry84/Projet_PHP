<?php
// faire une requete dans la base de données pour recuperer toutes les photo
try {
    $bdd = new PDO(
        'mysql:host=' . BD_HOST . ';
            dbname=' . BD_DBNAME . '; charset=utf8',
        BD_USER,
        BD_PWD
    );
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur :' . $e->getMessage());
}

$recup = $bdd->query('
        select *
        from Photo
         
    ');
    
    $recup2 = $bdd->query('
        select *
        from Photo
         
    ');

$data = $recup->fetchAll();
$cat= $recup3->fetchAll();


//appel de la vue
require_once(PATH_VIEWS . $page . '.php');
