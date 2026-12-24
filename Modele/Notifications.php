<?php
include_once("Connexion.php");

class Notifications
{
    private $id;
    private $utilisateur_id;
    private $type;
    private $reference_id;
    private $is_read;
    private $dateCreation;

    public function __construct($id=null, $utilisateur_id=null, $type=null, $reference_id=null, $is_read=null, $dateCreation=null)
    {
        $this->id = $id;
        $this->utilisateur_id = $utilisateur_id;
        $this->type = $type;
        $this->reference_id = $reference_id;
        $this->is_read = $is_read;
        $this->dateCreation = $dateCreation;
    }

    public function __get($att)
    {
        if (!isset($this->$att))
            return "erreur. Attribut non défini!";
        return $this->$att;
    }

    public function __set($att, $val)
    {
        $this->$att = $val;
    }

    public function __isset($att)
    {
        return isset($this->$att);
    }

  public function ajouter($utilisateur_id, $type, $reference_id)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT id FROM demande_amis WHERE id = ?");
        $stmt->execute([$reference_id]);
        if($stmt->fetchColumn() == 0){
           return false;
        }
        $stmt = $bdd->prepare("INSERT INTO notifications (utilisateur_id, type, reference_id, is_read, dateCreation)
           VALUES (:utilisateur_id, :type, :reference_id, 0, NOW())");
        
        $stmt->bindParam(":utilisateur_id", $utilisateur_id);
        $stmt->bindParam(":type", $type);
        $stmt->bindParam(":reference_id", $reference_id);
        
        return $stmt->execute();
    }
   public function obtenirNotifications($utilisateurId)
    {
        global $bdd;

       $stmt = $bdd->prepare( "SELECT n.*,
    d.demandeur_id,
    d.recepteur_id,
    d.statut,
    u1.nom AS demandeur_nom,
    u2.nom AS recepteur_nom

FROM notifications n
LEFT JOIN demande_amis d ON n.reference_id = d.id
LEFT JOIN utilisateurs u1 ON u1.id = d.demandeur_id
LEFT JOIN utilisateurs u2 ON u2.id = d.recepteur_id

WHERE n.utilisateur_id = :id
");

        $stmt->bindParam(":id", $utilisateurId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marquerCommeLue($id)
    {
        global $bdd;

        $stmt = $bdd->prepare(" UPDATE notifications SET is_read = 1 WHERE id = :id");
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function marquerToutCommeLu($userId)
    {
        global $bdd;
        $stmt = $bdd->prepare(" UPDATE notifications SET is_read = 1 WHERE utilisateur_id = :id");
        $stmt->bindParam(":id", $userId);
        return $stmt->execute();
    }

    public function compterNonLues($userId)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT COUNT(*) as total FROM notifications WHERE utilisateur_id = :id AND is_read = 0");
        $stmt->bindParam(":id", $userId);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
 
    public function notificationExiste($utilisateur_id, $type, $reference_id)
    {
        global $bdd;
        
        $stmt = $bdd->prepare("SELECT COUNT(*) as total  FROM notifications 
            WHERE utilisateur_id = :utilisateur_id 
            AND type = :type 
            AND reference_id = :reference_id
        ");  
        $stmt->bindParam(":utilisateur_id", $utilisateur_id);
        $stmt->bindParam(":type", $type);
        $stmt->bindParam(":reference_id", $reference_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] > 0;
    }

    public function creerNotification($utilisateur_id, $type, $reference_id)
    {
        if($this->notificationExiste($utilisateur_id, $type, $reference_id)) {
            return true; 
        } 
        return $this->ajouter($utilisateur_id, $type, $reference_id);
    }
}
?>