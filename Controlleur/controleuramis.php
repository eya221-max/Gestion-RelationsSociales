<?php
session_start();

require_once("../Modele/Connexion.php");
require_once("../Modele/amis.php");

if(!isset($_SESSION['id'])){
    header("Location: ../Vue/Viewlogin.php");
    exit();
}

$userId = (int) $_SESSION['id'];
$amisModel = new Amis();

$friends = $amisModel->obtenirAmis($userId);

if(isset($_GET['action']) && $_GET['action'] === "supprimer"){
    if(!empty($_GET['friend_id'])){
        $friendId = (int) $_GET['friend_id'];
        if($friendId !== $userId){
            $amisModel->supprimer($userId, $friendId);
        }
    }
    header("Location: controleuramis.php");
    exit();
}
if(isset($_POST['recherche']))
{
    $motCle = $_POST['keyword'];
    $resultats = amis::rechercher($motCle, $_SESSION['id']);
    $_SESSION['resultatsRecherche'] = $resultats;
    header("Location: ../Vue/Viewamis.php");
    exit();
}

require_once("../Vue/Viewamis.php");
?>