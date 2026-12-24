<?php
session_start();
include_once("../Vue/main.php");
include_once("../Modele/Utilisateurs.php"); 


if(!isset($_SESSION['id'])){
    header("Location: Viewlogin.php");
    exit();
}
$user = Utilisateurs::obtenirUnUtilisateur($_SESSION['id']);
?>

<div class="form-container">
    <h2>Modifier/Supprimer mon profil</h2>
    <form method="POST" action="../Controlleur/controleurutilisateur.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nom">Nom complet :</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="image">Nouvelle photo de profil :</label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if($user['image']){ ?>
                <p>Image actuelle : <?php echo $user['image']; ?></p>
            <?php } ?>
        </div>
        
        <div class="form-group">
            <label for="password">Nouveau mot de passe (laisser vide pour ne pas changer) :</label>
            <input type="password" id="password" name="password" minlength="6">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirmer le nouveau mot de passe :</label>
            <input type="password" id="confirm_password" name="confirm_password">
        </div>
        
        <button type="submit" name="modifier">Modifier</button>
         <button type="submit" name="supprimer">supprimer</button>
        
    </form>
</div>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f7fb;
}

/* container */
.form-container {
    width: 450px;
    margin: 50px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* title */
.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* form groups */
.form-group {
    margin-bottom: 15px;
}

/* labels */
.form-group label {
    display: block;
    margin-bottom: 5px;
    color: #34495e;
    font-weight: bold;
}

/* inputs */
.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #dcdde1;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
}

.form-group input:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 5px rgba(74,144,226,0.3);
}

/* buttons */
button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

/* modifier button */
button[name="modifier"] {
    background: #4a90e2;
    color: white;
}

button[name="modifier"]:hover {
    background: #357abd;
}

/* supprimer button */
button[name="supprimer"] {
    background: #e74c3c;
    color: white;
}

button[name="supprimer"]:hover {
    background: #c0392b;
}

/* image text */
.form-group p {
    font-size: 13px;
    color: #666;
    margin-top: 5px;
}
    </style>
