<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: acceuil.php');
    exit();
}

$sql = "SELECT v.*, c.nom, c.prenom, u.nom as vendeur 
        FROM ventes v 
        JOIN clients c ON v.code_client = c.code_client 
        JOIN utilisateurs u ON v.id_utilisateur = u.id
        ORDER BY v.id_vente DESC";
$result = $pdo->query($sql);
$total = 0;

?>

<!DOCTYPE html>
<html>

<head>
    <title>Liste des ventes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Liste des ventes</h1>
        </div>

        <div class="content-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Vendeur</th>
                </tr>
                <?php while($row = $result->fetch()): 
                $total += $row['total_vente'];
            ?>
                <tr>
                    <td><?php echo $row['id_vente']; ?></td>
                    <td><?php echo $row['date_vente']; ?></td>
                    <td><?php echo $row['prenom'] . ' ' . $row['nom']; ?></td>
                    <td><?php echo number_format($row['total_vente'], 2); ?> €</td>
                    <td><?php echo $row['vendeur']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>

            <p class="total">Total général: <?php echo number_format($total, 2); ?> €</p>

            <div>
                <a href="acceuil.php" class="btn">retour à l'acceuil</a>
            </div>
        </div>
    </div>
</body>

</html>