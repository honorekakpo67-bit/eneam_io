<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$sql = "SELECT * FROM clients";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Liste des clients</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Liste des clients</h1>
        </div>

        <div class="content-box">
            <table>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse</th>
                    <th>Âge</th>
                    <th>Email</th>
                </tr>
                <?php while($row = $result->fetch()): ?>
                <tr>
                    <td><?php echo $row['code_client']; ?></td>
                    <td><?php echo $row['nom']; ?></td>
                    <td><?php echo $row['prenom']; ?></td>
                    <td><?php echo $row['adresse']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['mail']; ?></td>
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