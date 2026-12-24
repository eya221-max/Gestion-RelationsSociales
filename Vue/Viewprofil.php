<?php
session_start();
include_once("../Vue/main.php");
require_once("../Modele/Utilisateurs.php");
require_once("../Modele/amis.php");

if(!isset($_SESSION['id'])){
    header("Location: Viewlogin.php");
    exit();
}


$user = Utilisateurs::obtenirUnUtilisateur($_SESSION['id']);
$friendsCount = Amis::compterAmis($_SESSION['id']);
?>
<div class="profile-page">

    <div class="profile-card">
        <h1><?php echo $user['nom']; ?></h1>
        <p>Email : <?php echo $user['email']; ?></p>
        <p>Membre depuis : <?php echo date('d/m/Y', strtotime($user['dateCreation'])); ?></p>
        <p>Nombre d'amis : <?php echo $friendsCount; ?></p>
    </div>

    <div class="menu-grid">

        <a class="menu-item" href="../Vue/Viewdemande.php">
            👥 <span>Demandes</span>
        </a>

        <a class="menu-item" href="../Vue/Viewrecherche.php">
            🔎 <span>Recherche</span>
        </a>

        <a class="menu-item" href="../Controlleur/controleuramis.php">
            🤝 <span>Mes amis</span>
        </a>

        <a class="menu-item" href="../Controlleur/controleurNotifications.php">
            🔔 <span>Notifications</span>
        </a>

        <a class="menu-item" href="../Vue/Viewmodifier.php">
            ✏️ <span>Modifier / Supprimer <br>profil</span>
        </a>

        <a class="menu-item danger"  href="../Controlleur/controleurutilisateur.php?logout=1">
            🚪 <span>Déconnexion</span>
        </a>

    </div>

</div>
<style>
    body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
}

/* page center */
.profile-page {
    width: 100%;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 25px;
}

/* profile box */
.profile-card {
    background: white;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    text-align: center;
    width: 350px;
}

.profile-card h1 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.profile-card p {
    margin: 5px 0;
    color: #555;
}

/* GRID MENU */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(2, 180px);
    gap: 15px;
}

/* MENU ITEMS */
.menu-item {
    background: white;
    padding: 15px;
    border-radius: 12px;
    text-decoration: none;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    font-weight: bold;
    color: #2c3e50;

    box-shadow: 0 5px 12px rgba(0,0,0,0.06);
    transition: 0.3s;
}

/* hover */
.menu-item:hover {
    background: #4a90e2;
    color: white;
    transform: translateY(-3px);
}

/* icons bigger */
.menu-item span {
    margin-top: 5px;
    font-size: 14px;
}

/* logout special */
.menu-item.danger {
    background: #ffecec;
    color: #e74c3c;
}

.menu-item.danger:hover {
    background: #e74c3c;
    color: white;
}
    </style>