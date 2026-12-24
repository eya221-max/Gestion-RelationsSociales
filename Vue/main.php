<?php 
//session_start();
if(isset($_SESSION['id'])){ 
    
    ?>

<nav class="navbar">
    <div class="nav-container">

        <a href="../Vue/Viewprofil.php" class="nav-brand">
            🌐 SocialNetwork
        </a>

        <ul class="nav-menu">

            <li><a href="../Vue/Viewprofil.php">🏠 Accueil</a></li>

            <li><a href="../Vue/Viewrecherche.php">🔎 Rechercher</a></li>

            <li><a href="../Controlleur/controleuramis.php">👥 Mes Amis</a></li>

            <li><a href="../Vue/Viewdemande.php">📩 Demandes</a></li>

            <li><a href="../Controlleur/controleurNotifications.php">
                🔔 Notifications
                <?php if(isset($unreadCount) && $unreadCount > 0){ ?>
                    <span class="badge"><?= $unreadCount ?></span>
                <?php } ?>
            </a></li>

            <li><a href="../Vue/Viewprofil.php">👤 Profil</a></li>

            <li><a href="../Vue/Viewlogin.php">🚪 Déconnexion</a></li>

        </ul>

    </div>
</nav>

<?php } ?>
<style>
    body{
    margin:0;
    font-family: "Segoe UI", sans-serif;
    background:#f4f6fb;
}

/* NAVBAR */
.navbar{
    background: linear-gradient(90deg,#1f2c3a,#2c3e50);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    position: sticky;
    top:0;
    z-index:1000;
}

/* container */
.nav-container{
    width:92%;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
}

/* brand */
.nav-brand{
    color:white;
    font-size:20px;
    font-weight:bold;
    text-decoration:none;
    letter-spacing:1px;
}

/* menu */
.nav-menu{
    list-style:none;
    display:flex;
    gap:10px;
    margin:0;
    padding:0;
}

/* links */
.nav-menu li a{
    color:#ecf0f1;
    text-decoration:none;
    padding:8px 12px;
    border-radius:10px;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:6px;
    transition:0.3s ease;
}

/* hover effect */
.nav-menu li a:hover{
    background:#4a90e2;
    transform: translateY(-2px);
    box-shadow:0 4px 10px rgba(74,144,226,0.3);
}

/* active */
.nav-menu li a.active{
    background:#4a90e2;
    color:white;
}

/* notification badge */
.badge{
    background:#e74c3c;
    color:white;
    font-size:11px;
    padding:2px 7px;
    border-radius:50%;
    margin-left:5px;
    font-weight:bold;
}

/* RESPONSIVE */
@media(max-width:900px){
    .nav-menu{
        flex-direction:column;
        position:absolute;
        top:60px;
        right:10px;
        background:#2c3e50;
        padding:10px;
        border-radius:10px;
        display:none;
    }

    .nav-menu.show{
        display:flex;
    }
}
    </style>