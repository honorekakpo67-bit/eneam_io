<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$message = '';

if(isset($_POST['vendre'])) {
    $client = $_POST['code_client'];
    $article = $_POST['code_article'];
    $quantite = $_POST['quantite'];
    $user_id = $_SESSION['user_id'];
    
    // Récupérer le prix
    $sql = "SELECT prix FROM articles WHERE code_article='$article'";
    $result = $pdo->query($sql);
    $prix = $result->fetchColumn();
    $total = $prix * $quantite;
    
    // Insérer la vente
    $sql = "INSERT INTO ventes (code_client, id_utilisateur, total_vente) VALUES ('$client', '$user_id', '$total')";
    $pdo->exec($sql);
    $id_vente = $pdo->lastInsertId();
    
    // Insérer la ligne
    $sql = "INSERT INTO lignes_vente (id_vente, code_article, quantite, prix_unitaire, sous_total) 
            VALUES ('$id_vente', '$article', '$quantite', '$prix', '$total')";
    $pdo->exec($sql);
    
    $message = "<div class='success'>Vente effectuée! Total: " . number_format($total, 2) . " €</div>";
}

$clients = $pdo->query("SELECT * FROM clients")->fetchAll();
$articles = $pdo->query("SELECT * FROM articles")->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Effectuer une vente</title>
    <link rel="stylesheet" href="style.css">

    <head>

    <body>
        <div class="container">
            <div class="header">
                <h1>Effectuer une vente</h1>
            </div>
            <div class="content-box"><?php echo $message;
    ?><form method="POST" class="sale-form">
                    <div class="form-group"><label>Client:</label><select name="code_client" required>
                            <option value="">-- Choisir --</option><?php foreach($clients as $c): ?><option
                                value="<?php echo $c['code_client']; ?>"><?php echo $c['prenom'] . ' '. $c['nom'];
    ?></option><?php endforeach;
    ?>
                        </select></div>
                    <div class="form-group"><label>Article:</label><select name="code_article" required>
                            <option value="">-- Choisir --</option><?php foreach($articles as $a): ?><option
                                value="<?php echo $a['code_article']; ?>"><?php echo $a['description'] . ' - '. number_format($a['prix'], 2) . ' €';
    ?></option><?php endforeach;

    ?>
                        </select></div>
                    <div class="form-group"><label>Quantité:</label><input type="number" name="quantite" min="1"
                            value="1" required></div><button type="submit" name="vendre">Valider la vente</button>
                </form>
            </div>
            <div>
                <a href="acceuil.php" class="btn"
                    style="margin-left: -50px;display:inline-block;padding: 10px 20px;">retour
                    l'acceuil</a>

            </div>
        </div>
        </div>
    </body>

    }

</html>