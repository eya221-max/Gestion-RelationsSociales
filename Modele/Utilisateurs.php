<?php
    require_once(__DIR__ . "/Connexion.php");
class Utilisateurs{

    private $id;
    private $nom;
    private $email;
    private $motDePasse;
    private $image;
    private $dateCreation;
    
   function  __construct($id=null, $nom=null, $email=null, $motDePasse=null, $image=null, $dateCreation=null){
        $this->id=$id;
        $this->nom=$nom;
        $this->email=$email;
        $this->motDePasse=$motDePasse;
        $this->image=$image;
         $this->dateCreation=$dateCreation;
        
    }
    function __get($att)
    {
        if (!isset($this->$att)) 
        return "erreur. Attribut non défini pour l'objet! <br>";
        return $this->$att;
    }
    function __set($att, $val)
    {
        $this->$att = $val;
    }
    function __isset($att)
    {
        return isset($this->$att);
    }
    function __toString()
    {
          return $this->id." - ".$this->nom." - ".$this->email." - ".$this->motDePasse." - ".$this->image." - ".$this->dateCreation;
    }
public function inscrire(){

    global $bdd;

    $this->motDePasse =
        password_hash($this->motDePasse, PASSWORD_BCRYPT);

    $stmt = $bdd->prepare("INSERT INTO utilisateurs (nom,email,motDePasse,image,dateCreation)VALUES(:nom,:email,:motDePasse,:image,NOW())");

    $stmt->bindParam(':nom',$this->nom);
    $stmt->bindParam(':email',$this->email);
    $stmt->bindParam(':motDePasse',$this->motDePasse);
    $stmt->bindParam(':image',$this->image);

    if($stmt->execute()){
        $this->id = $bdd->lastInsertId(); 
        return true;
    }

    return false;
}
    public function connecter(){

    global $bdd;
    $stmt = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $stmt->bindParam(":email",$this->email);
    $stmt->execute();
    if($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        if(password_verify($this->motDePasse,$row['motDePasse']))
        {
            $this->id = $row['id'];
            $this->nom = $row['nom'];
            $this->image = $row['image'];
            return true;
        }
    }

    return false;
}
    
   public function modifier() {
    global $bdd;

    $fields = "nom = :nom, email = :email";
    if(!empty($this->image)){
        $fields .= ", image = :image";
    }

    if(!empty($this->motDePasse)){
        $fields .= ", motDePasse = :motDePasse";
        $this->motDePasse = password_hash($this->motDePasse, PASSWORD_BCRYPT);
    }
    $stmt = $bdd->prepare("UPDATE utilisateurs SET $fields WHERE id = :id");

    $stmt->bindParam(':nom', $this->nom);
    $stmt->bindParam(':email', $this->email);
    $stmt->bindParam(':id', $this->id);

    if(!empty($this->image)){
        $stmt->bindParam(':image', $this->image);
    }

    if(!empty($this->motDePasse)){
        $stmt->bindParam(':motDePasse', $this->motDePasse);
    }

    return $stmt->execute();
}
    
    public function supprimer() {
         global $bdd;
    $stmt = $bdd->prepare("DELETE FROM utilisateurs WHERE id = :id");
    $stmt->bindParam(':id', $this->id);
    $stmt->execute();
    }
    
public static function rechercher($motCle, $userIdCourant)
{
    global $bdd;

    $stmt = $bdd->prepare(" SELECT u.id, u.nom, u.email, u.image,
        CASE
            WHEN d.statut = 'ACCEPTEE' THEN 'friends'
            WHEN d.statut = 'EN_ATTENTE' AND d.demandeur_id = :me THEN 'pending_sent'
            WHEN d.statut = 'EN_ATTENTE' AND d.recepteur_id = :me THEN 'pending_received'
            ELSE 'none'
        END AS status
        FROM utilisateurs u
        LEFT JOIN demande_amis d
        ON (
            (d.demandeur_id = :me AND d.recepteur_id = u.id)
            OR
            (d.recepteur_id = :me AND d.demandeur_id = u.id)
        )
        WHERE (u.nom LIKE :motCle OR u.email LIKE :motCle)
        AND u.id != :me
        ORDER BY u.nom
    ");

    $stmt->bindValue(":motCle", "%".$motCle."%");
    $stmt->bindValue(":me", $userIdCourant);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    
    public static function obtenirUnUtilisateur($id) {
            global $bdd;
        $stmt =  $bdd->prepare("SELECT * FROM utilisateurs WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>