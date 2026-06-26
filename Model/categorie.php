<?php

class Categorie{
    private ?int $idCategorie;
    private string $nomCategorie;

    public function __construct($idCategorie, $nomCategorie){
        $this->idCategorie=$idCategorie;
        $this->nomCategorie=$nomCategorie;
    }
    public function setIdCategorie($idCategorie)
    {
        $this->idCategorie=$idCategorie;
    }
    public function getIdCategorie()
    {
        return $this->idCategorie;
    }
    public function setNom($nomCategorie)
    {
        $this->nomCategorie=$nomCategorie;
    }
    public function getNom()
    {
        return $this->nomCategorie;
    }
}

?>