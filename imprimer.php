<?php
require 'config.php';
require 'vendor/autoload.php';

use setasign\Fpdi\Fpdi;

ini_set('display_errors', 1);
error_reporting(E_ALL);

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

// 3. Vérifier template
$templatePath = __DIR__ . '/file.pdf';
if (!file_exists($templatePath)) {
    die("❌ Template file.pdf introuvable à : $templatePath");
}

// 4. Charger FPDI avec template
$pdf = new Fpdi();
$pdf->AddPage();
$pdf->setSourceFile($templatePath);
$tplIdx = $pdf->importPage(1);
$pdf->useTemplate($tplIdx, 0, 0, 210);

// 5. Écrire données
$pdf->SetFont('Arial', '', 12);

$pdf->SetXY(50, 40);
$pdf->Write(0, 'ID: ' . ($row['malade_id'] ?? ''));

$pdf->SetXY(50, 50);
$pdf->Write(0, 'Nom: ' . ($row['nom_prenom'] ?? ''));

$pdf->SetXY(50, 60);
$pdf->Write(0, 'Date de naissance: ' . ($row['date_naissance'] ?? ''));

$pdf->SetXY(50, 70);
$pdf->Write(0, 'Pharmacie: ' . ($row['nom_pharmacie'] ?? 'Non spécifiée'));

$pdf->SetXY(50, 80);
$pdf->Write(0, 'Date achat: ' . ($row['date_achat'] ?? 'N/A'));

// 6. Sortie PDF
$filename = "dossier_" . $row['malade_id'] . ".pdf";
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
$pdf->Output('I', $filename);
exit;
