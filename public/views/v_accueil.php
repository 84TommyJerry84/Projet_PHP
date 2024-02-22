<?php
//  En tête de page
?>
<?php require_once(PATH_VIEWS . 'header.php'); ?>

<!--  Zone message d'alerte -->
<?php require_once(PATH_VIEWS . 'alert.php'); ?>

<!--  Début de la page -->
<h1><?= TITRE_PAGE_ACCUEIL_TOUS ?></h1>

<form action="index.php" method="post">
    <select name="Categorie">
    <option value="Animaux">animaux</option>
    <option value="Repas">repas</option>
	<option value="Monuments">monument</option>
  </select>
</form>


<?php
//print_r($data);


for ($i = 0; $i < count($data); $i++) {

    if(data[$i]['cat'])

    echo (
    
        "<img src=".PATH_IMAGES.$data[$i]['nomFich'].">"
     
    );
}
?>

<!--  Fin de la page -->

<!--  Pied de page -->


<?php require_once(PATH_VIEWS . 'footer.php');
