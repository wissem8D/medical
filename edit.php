<?php
require 'config.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    echo "ID manquant.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM malades WHERE id = ?");
$stmt->execute([$id]);
$malade = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom_prenom'] ?? '';
    $date = $_POST['date_naissance'] ?? '';
    $pharmacie = $_POST['pharmacie'] ?? '';

    $update = $pdo->prepare("UPDATE malades SET nom_prenom = ?, date_naissance = ?, pharmacie = ? WHERE id = ?");
    $update->execute([$nom, $date, $pharmacie, $id]);

    echo "<p style='font-family:Arial; color:green; text-align:center;'>✅ Dossier mis à jour avec succès. <a href='dashboard.php'>Retour à la liste</a></p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Éditer Dossier Médical</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 380px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }
        input:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #007BFF;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Éditer Dossier Médical</h2>
        <form method="post">
            <label>Nom & Prénom :</label>
            <input type="text" name="nom_prenom" value="<?= htmlspecialchars($malade['nom_prenom']) ?>" required>
            
            <label>Date de naissance :</label>
            <input type="date" name="date_naissance" value="<?= htmlspecialchars($malade['date_naissance']) ?>" required>

            <label>Pharmacie :</label>
            <input type="text" name="pharmacie" value="<?= htmlspecialchars($malade['pharmacie'] ?? '') ?>" required>
            
            <button type="submit">💾 Enregistrer</button>
        </form>
        <a class="back-link" href="dashboard.php">⬅ Retour</a>
    </div>
</body>
</html>
