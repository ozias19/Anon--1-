<?php 

if (isset($_POST['valider'])) {
    if(!empty($_POST['pseudo']) AND !empty($_POST['password'] )) {
        $pseudo_par_defaut = "admin";
        $password_par_defaut = "admin123";

        $pseudo_saisi = htmlspecialchars($_POST['pseudo']);
        $password_saisi = htmlspecialchars($_POST['password']);

        if ($pseudo_saisi == $pseudo_par_defaut AND $password_saisi == $password_par_defaut) {
           $_SESSION['password'] = $password_saisi;
           header ('Location: admin.php');
        }else {
            echo "Votre mot de passe ou pseudo est inorrect....";
        }
    }else{
        echo "Veuillez remplir tout les champs...";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Connection</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>Conexion</h2>
            <form method="POST" action="">
                <div class="user-box">
                    <input type="text" name="pseudo" required="" autocomplete="off">
                    <label>Pseudo</label>
                </div>
                <div class="user-box">
                    <input type="password" name="password" required="">
                    <label>Password</label>
                </div>
                <button type="submit" name="valider">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    Connexion
                </button>
            </form>
        </div>
    </div>
</body>
</html>
