
<?php
session_start();
require_once(__DIR__ . "/../Modele/Utilisateurs.php");
global $bdd;

if(isset($_POST['inscrire']))
{
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if($password != $confirm){
        header("Location: ../Vue/Viewinscription.php");
        exit();
    }
    $imageName = "default.png";
if(!empty($_FILES['image']['name']))
{
    $dossier = "../uploads/";
    if(!file_exists($dossier)){
        mkdir($dossier);
    }
    $imageName = time()."_".$_FILES['image']['name']; //na3mil lwa9t bech maysirich duplication lzouz tsawer kifkif
    move_uploaded_file($_FILES['image']['tmp_name'], $dossier.$imageName);
}
    $user = new Utilisateurs();
    $user->nom = $nom;
    $user->email = $email;
    $user->motDePasse = $password;
    $user->image = $imageName;

     
    if($user->inscrire()){
        
    $_SESSION['id'] = $user->id;  
    $_SESSION['nom'] = $user->nom;
    $_SESSION['image'] = $user->image;
       header("Location: ../Vue/Viewprofil.php");
    }
    else{
        header("Location: ../Vue/Viewinscription.php");
        exit();
    }
}
if(isset($_POST['login']))
{
    $user = new Utilisateurs();
    $user->email = $_POST['email'];
    $user->motDePasse = $_POST['password'];
    if($user->connecter())
    {
        $_SESSION['id'] = $user->id;
        $_SESSION['nom'] = $user->nom;
        $_SESSION['image'] = $user->image;
        header("Location: ../Vue/Viewprofil.php");
        exit();
    }
    else{
        header("Location: ../Vue/Viewlogin.php");
        exit();
    }
}

if(isset($_GET['logout']))
{
    session_unset();
    session_destroy();
    header("Location: ../Vue/Viewlogin.php");
    exit();
}

if(isset($_POST['modifier']))
{
    $user = new Utilisateurs();
    $user->id = $_SESSION['id'];
    $user->nom = $_POST['nom'];
    $user->email = $_POST['email'];
    if(!empty($_POST['password'])){
        $user->motDePasse = $_POST['password'];
    }
    if(!empty($_FILES['image']['name'])){
        $dossier = "../uploads/";
        if(!file_exists($dossier)){
            mkdir($dossier);
        }
        $imageName = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],$dossier.$imageName);
        $user->image = $imageName;
        $_SESSION['image'] = $imageName;
    }
    if($user->modifier()){
        $_SESSION['nom']=$user->nom;
        header("Location: ../Vue/Viewprofil.php");
        exit();
    }
}
if(isset($_POST['supprimer']))
{
    $user = new Utilisateurs();
    $user->id = $_SESSION['id'];
    $user->supprimer();
     session_unset();    
    session_destroy();
    header("Location: ../Vue/Viewinscription.php");
    exit();
}

if(isset($_POST['recherche']))
{
    $motCle = $_POST['keyword'];
    $resultats = Utilisateurs::rechercher($motCle, $_SESSION['id']);
    $_SESSION['resultatsRecherche'] = $resultats;
    header("Location: ../Vue/Viewrecherche.php");
    exit();
}

?>