<?php include_once("../Vue/main.php") ?>

<div class="form-container">
    <h2>Inscription</h2>
    <form method="POST" action="../Controlleur/controleurutilisateur.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nom">Nom complet :</label>
            <input type="text" id="nom" name="nom" required><br><br>
        </div>
        
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required minlength="3"><br><br>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirmer le mot de passe :</label>
            <input type="password" id="confirm_password" name="confirm_password" required><br><br>
        </div>
        
        <div class="form-group">
            <label for="image">Photo de profil :</label>
            <input type="file" id="image" name="image" accept="image/*"><br><br>
        </div>
        
        <button type="submit" name="inscrire">S'inscrire</button><br><br>
        
        <p>Déjà un compte ? <a href="../Vue/Viewlogin.php">Se connecter</a></p>
    </form>
</div>
<style>
    /* ===== RESET ===== */
{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* ===== BODY ===== */
body{
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    height:120vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== CONTAINER ===== */
.form-container{
    background:white;
    padding:35px;
    width:400px;
    border-radius:12px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
}

/* ===== TITLE ===== */
.form-container h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

/* ===== FORM GROUP ===== */
.form-group{
    margin-bottom:15px;
}

.form-group label{
    font-weight:bold;
    color:#555;
    display:block;
    margin-bottom:5px;
}

/* ===== INPUT ===== */
.form-group input{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}

.form-group input:focus{
    border-color:#667eea;
    box-shadow:0 0 6px rgba(102,126,234,0.4);
}

/* ===== FILE INPUT ===== */
input[type="file"]{
    border:none;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#5a67d8;
}

/* ===== LINKS ===== */
p{
    text-align:center;
    margin-top:15px;
}

a{
    text-decoration:none;
    color:#667eea;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}
</style>