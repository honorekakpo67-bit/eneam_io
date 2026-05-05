<?php
require_once 'config.php';

$message = '';
$error = '';

if ($_POST) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Requête correcte - SANS id_client
    $sql = "INSERT INTO utilisateurs (nom, prenom, email, password) VALUES (:nom, :prenom, :email, :password)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => $password
        ]);
        $message = "✅ Inscription réussie ! <a href='index.php'>Connectez-vous</a>";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "❌ Cet email existe déjà. <a href='index.php'>Connectez-vous</a>";
        } else {
            $error = "❌ Erreur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Inscription - ENEAM</title>
    <style>
    body {
        font-family: Arial;
        padding: 40px;
        background: #f0f2f5;
    }

    .container {
        max-width: 500px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
    }

    input,
    button {
        padding: 10px;
        width: 100%;
        margin: 5px 0 15px 0;
    }

    button {
        background: #1a3a5c;
        color: white;
        border: none;
        cursor: pointer;
    }

    .success {
        color: green;
        background: #e6ffe6;
        padding: 10px;
        border-radius: 5px;
    }

    .error {
        color: red;
        background: #ffe6e6;
        padding: 10px;
        border-radius: 5px;
    }

    h1 {
        text-align: center;
        color: #1a3a5c;
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>Inscription ENEAM</h1>

        <?php if ($message): ?>
        <div class="success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <p><input type="text" name="nom" placeholder="Nom" required></p>
            <p><input type="text" name="prenom" placeholder="Prénom" required></p>
            <p><input type="email" name="email" placeholder="Email" required></p>
            <p><input type="password" name="password" placeholder="Mot de passe" required></p>
            <p><button type="submit">S'inscrire</button></p>
        </form>

        <p style="text-align: center;"><a href="index.php">Déjà inscrit ? Se connecter</a></p>
    </div>
</body>

</html>