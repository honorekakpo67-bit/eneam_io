<?php 
require_once 'config.php' ;

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - ENEAM</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        padding: 40px;
    }

    /* Titre principal */
    .titre-principal {
        text-align: center;
        font-size: 48px;
        color: #1a3a5c;
        margin-bottom: 10px;
    }

    .sous-titre {
        text-align: center;
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
    }

    /* Info utilisateur */
    .user-info {
        text-align: right;
        background: #e9ecef;
        padding: 10px 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    /* Menu vertical */
    .menu-vertical {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 400px;
        margin: 0 auto;
    }

    .menu-vertical a {
        display: block;
        padding: 15px 20px;
        background: white;
        color: #1a3a5c;
        text-decoration: none;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        transition: 0.3s;
    }

    .menu-vertical a:hover {
        background: #1a3a5c;
        color: white;
        border-color: #1a3a5c;
    }

    .menu-vertical .quitter {
        background: #dc3545;
        color: white;
        margin-top: 10px;
    }

    .menu-vertical .quitter:hover {
        background: #c82333;
    }
    </style>
</head>

<body>

    <div class="titre-principal">BIENVENUE À L'ENEAM</div>
    <div class="sous-titre">Université d'Abomey-Calavi</div>

    <div class="user-info">
        Connecté : <?php echo $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']; ?>
    </div>

    <div class="menu-vertical">
        <a href="liste_article.php">LISTE DES ARTICLES</a>
        <a href="liste_utilisateur.php"> LISTE DES UTILISATEURS</a>
        <a href="liste_client.php"> LISTE DES CLIENTS</a>
        <a href="liste_vente.php"> LISTE DES VENTES</a>
        <a href="effectuer_vente.php"> EFFECTUER UNE VENTE</a>
        <a href="logout.php" class="quitter"> QUITTER</a>
    </div>

</body>

</html>