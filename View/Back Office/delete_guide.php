<?php
include_once "../../Controller/guideC.php";
    $guideController=new GuideController();
    $guideController->deleteGuide($_POST["id"]);
    header('Location: afficher_categorie.php');

?>
