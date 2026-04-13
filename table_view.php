<?php
require 'config.php'; // Make sure this connects $pdo

if (!isset($rows)) {
    $stmt = $pdo->query("
        SELECT 
            m.id AS malade_id,
            m.nom_prenom AS malade_nom,
            m.date_naissance,
            p.nom_pharmacie,
            p.date_achat
        FROM malades m
        LEFT JOIN pharmacie p ON m.id = p.malade_id
        ORDER BY m.id DESC
    ");
    $rows = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des dossiers médicaux</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        .table-section {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
        }
        .table-section .table-container {
            width: 100%;
            max-width: 900px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 8px 24px rgba(0,0,0,0.10);
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 8px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        .btn {
            border: none;
            border-radius: 4px;
            padding: 5px 14px;
            color: white;
            cursor: pointer;
            margin-right: 6px;
            text-decoration: none;
            font-size: 1em;
        }
        .btn.orange { background: #ff9800; }
        .btn.blue { background: #17a2b8; }
        .btn.red { background: #dc3545; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
<section class="table-section">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Date de naissance</th>
                    <th>Pharmacie</th>
                    <th>Date achat</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['malade_id']) ?></td>
                            <td><?= htmlspecialchars($row['malade_nom']) ?></td>
                            <td><?= htmlspecialchars($row['date_naissance']) ?></td>
                            <td><?= htmlspecialchars($row['nom_pharmacie']) ?></td>
                            <td><?= htmlspecialchars($row['date_achat']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= urlencode($row['malade_id']) ?>" class="btn blue">Edit</a>
                                <a href="delete.php?id=<?= urlencode($row['malade_id']) ?>" class="btn red"
                                   onclick="return confirm('Voulez-vous vraiment supprimer ce dossier ?');">Delete</a>
                                <a href="imprimer.php?id=<?= urlencode($row['malade_id']) ?>" class="btn orange" target="_blank">Imprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding:24px;font-size:1.1rem;">Aucun dossier trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</body>
</html>