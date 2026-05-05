<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Ajout d'article
if(isset($_POST['ajouter'])) {
    $code = $_POST['code_article'];
    $desc = $_POST['description'];
    $prix = $_POST['prix'];
    $cat = $_POST['categorie'];
    
    $sql = "INSERT INTO articles VALUES ('$code', '$desc', '$prix', '$cat')";
    $pdo->exec($sql);
    header('Location: liste_article.php');
    exit();
}

$sql = "SELECT * FROM articles";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Liste des articles</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Liste des articles</h1>
        </div>

        <div class="content-box">
            <h3>Ajouter un article</h3>
            <form method="POST" class="inline-form">
                <input type="text" name="code_article" placeholder="Code" required>
                <input type="text" name="description" placeholder="Description" required>
                <input type="number" step="0.01" name="prix" placeholder="Prix" required>
                <select name="categorie">
                    <option>photo</option>
                    <option>video</option>
                    <option>informatique</option>
                    <option>divers</option>
                </select>
                <button type="submit" name="ajouter">Ajouter</button>
            </form>

            <table>
                <tr>
                    <th>Code</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                </tr>
                <?php while($row = $result->fetch()): ?>
                <tr>
                    <td><?php echo $row['code_article']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo number_format($row['prix'], 2); ?> €</td>
                    <td><?php echo $row['categorie']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <div>
                <a href="acceuil.php" class="btn"> retour l'acceuil</a>
            </div>


        </div>
    </div>
</body>

</html>