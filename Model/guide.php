<?php
class Guide{
    private ?int $id;
    private string $titre;
    private string $description;
    private string $url;
    private DateTime $date_creation;
    private int $idCategorie;

    public function __construct($id, $titre, $description, $url, $date_creation, $idCategorie)
    {
        $this->id=$id;
        $this->titre=$titre;
        $this->description=$description;
        $this->url=$url;
        $this->date_creation=$date_creation;
        $this->idCategorie=$idCategorie;
    }
    
    public function setId($id)
    {
        $this->id=$id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setTitre($titre)
    {
        $this->titre=$titre;
    }
    public function getTitre()
    {
        return $this->titre;
    }
    public function setDescription($description)
    {
        $this->description=$description;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function setUrl($url)
    {
        $this->url=$url;
    }
    public function getUrl()
    {
        return $this->url;
    }
    public function setDate_creation($date_creation)
    {
        $this->date_creation=$date_creation;
    }
    public function getDate_creation()
    {
        return $this->date_creation;
    }
    public function setIdCategorie($idCategorie)
    {
        $this->idCategorie=$idCategorie;
    }
    public function getIdCategorie()
    {
        return $this->idCategorie;
    }


}

?>