<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$sql = "SELECT * FROM utilisateurs";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Liste des utilisateurs</h1>
        </div>

        <div class="content-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Âge</th>
                    <th>Adresse</th>
                </tr>
                <?php while($row = $result->fetch()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nom']; ?></td>
                    <td><?php echo $row['prenom']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['adresse']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <div>
                <a href="acceuil.php" class="btn">retour à l'acceuil</a>
            </div>
        </div>
    </div>
    </div>
</body>

</html>