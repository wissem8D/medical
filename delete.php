<?php
require 'config.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    echo "ID manquant.";
    exit;
}

// Delete from pharmacie first if needed
$stmt = $pdo->prepare("DELETE FROM pharmacie WHERE malade_id = ?");
$stmt->execute([$id]);

// Then delete from malades
$stmt2 = $pdo->prepare("DELETE FROM malades WHERE id = ?");
$stmt2->execute([$id]);

// Redirect automatically to the list page (change filename if needed)
header("Location: dashboard.php");
exit;
?>