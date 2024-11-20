<?php
include_once "../../config.php";

class GuideController{
    
    public function listGuide(){
       $sql="SELECT * FROM guide";
       $db=config::getConnexion();
       try{
        $list=$db->query($sql);
        return $list;
       }
       catch(Exception $e){
        die("Error:". $e->getMessage());
}
}

    public function addGuide($guide)
    {
        $sql="INSERT INTO guide
        VALUES(null, :titre, :description, :url, :date_creation)";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute([
                'titre'=>$guide->getTitre(),
                'description'=>$guide->getDescription(),
                'url'=>$guide->getUrl(),
                'date_creation'=>$guide->getDate_creation()->format('Y-m-d'),
            ]);
        }
        catch(Exception $e)
        {
            echo "Error:". $e->getMessage();
        }
    }

    function deleteGuide($id)
    {
        $sql="DELETE FROM guide WHERE id = :id";
        $db=config::getConnexion();
        $req=$db->prepare($sql);
        $req->bindValue(':id', $id);

        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }
    function showGuide($id)
    {
        $sql="SELECT * from guide where id = $id";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();

            $guide=$query->fetch();
            return $guide;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    function updateGuide($guide, $id)
{
    try{
        $db=config::getConnexion();

        $query=$db->prepare(
            'UPDATE guide SET 
                titre=:titre,
                description=:description,
                url=:url,
                date_creation=:date_creation
            WHERE id=:id'
        );

        $query->execute([
            'id'=>$id,
            'titre'=>$guide->getTitre(),
            'description'=>$guide->getDescription(),
            'url'=>$guide->getUrl(), 
            'date_creation'=>$guide->getDate_creation()->format('Y-m-d')
        ]);

        echo $query->rowCount() . " records UPDATED successfully <br>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); 
    }
}
}


?>