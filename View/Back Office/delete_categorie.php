<?php
include_once "../../Controller/categorieC.php";
    $categorieController=new categorieController();
    $categorieController->deleteCategorie($_POST["idCategorie"]);
    header('Location: afficher_categorie.php');

?>
