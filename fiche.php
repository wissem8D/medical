<?php
require 'config.php';

// 1. Vérifier ID
$id = $_GET['id'] ?? '';
if (!$id) {
    die("❌ ID manquant.");
}

// 2. Récupérer données malade + pharmacie
$stmt = $pdo->prepare("
    SELECT 
        m.id AS malade_id, 
        m.nom_prenom, 
        m.date_naissance, 
        p.nom_pharmacie, 
        p.date_achat 
    FROM malades m 
    LEFT JOIN pharmacie p ON m.id = p.malade_id 
    WHERE m.id = ? 
    LIMIT 1
");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("❌ Dossier non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche malade</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; width: 400px; }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Informations du malade</h2>
        <p><strong>ID:</strong> <?= htmlspecialchars($row['malade_id']) ?></p>
        <p><strong>Nom:</strong> <?= htmlspecialchars($row['nom_prenom']) ?></p>
        <p><strong>Date de naissance:</strong> <?= htmlspecialchars($row['date_naissance']) ?></p>
        <p><strong>Pharmacie:</strong> <?= htmlspecialchars($row['nom_pharmacie'] ?? 'Non spécifiée') ?></p>
        <p><strong>Date achat:</strong> <?= htmlspecialchars($row['date_achat'] ?? 'N/A') ?></p>

        <!-- Bouton Imprimer -->
        <a class="btn" href="print.php?id=<?= $row['malade_id'] ?>" target="_blank">🖨️ Imprimer la fiche</a>
    </div>
</body>
</html>
