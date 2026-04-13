<?php
require 'config.php';


require_once __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nom = $_POST['adherent_name'] ?? '';
    $police = $_POST['police_number'] ?? '';
    $code = $_POST['code_adh'] ?? '';
    $adresse = $_POST['adresse'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO adherents (nom_prenom, police_num, code_adh, adresse_societe)
                           VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $police, $code, $adresse]);
    $adherent_id = $pdo->lastInsertId();

    
    $malade_nom = $_POST['malade_name'] ?? '';
    $malade_naissance = $_POST['birth_date'] ?? null;

    $stmt = $pdo->prepare("INSERT INTO malades (adherent_id, nom_prenom, date_naissance)
                           VALUES (?, ?, ?)");
    $stmt->execute([$adherent_id, $malade_nom, $malade_naissance]);
    $malade_id = $pdo->lastInsertId();

    
    $act_date = $_POST['act_date'] ?? null;
    $act_side = $_POST['act_side'] ?? '';
    $act_type = $_POST['act_type'] ?? '';
    $imf = $_POST['imf'] ?? '';
    $fees = $_POST['fees'] ?? 0;

    $stmt = $pdo->prepare("INSERT INTO actes_medicaux (malade_id, date_acte, cote, type_acte, imf, honoraires)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$malade_id, $act_date, $act_side, $act_type, $imf, $fees]);

    
    $pharmacie_nom = $_POST['pharmacy_name'] ?? '';
    $pharmacie_date = $_POST['pharmacy_date'] ?? null;
    $montant_total = $_POST['pharm_total'] ?? 0;
    $medicament = $_POST['medicament'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO pharmacie (malade_id, nom_pharmacie, date_achat, montant_total, nom_medicament)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$malade_id, $pharmacie_nom, $pharmacie_date, $montant_total, $medicament]);

    
    $html = "
    <h2 style='color:#004aad;'>Dossier Médical</h2>
    <table style='width:100%;border-collapse:collapse;font-size:16px;'>
    <tr><td><strong>Nom & Prénom adhérent:</strong></td><td>$nom</td></tr>
    <tr><td><strong>Numéro de police:</strong></td><td>$police</td></tr>
    <tr><td><strong>Code d’adhérent:</strong></td><td>$code</td></tr>
    <tr><td><strong>Adresse / Société:</strong></td><td>$adresse</td></tr>
    <tr><td><strong>Nom malade:</strong></td><td>$malade_nom</td></tr>
    <tr><td><strong>Date de naissance du malade:</strong></td><td>$malade_naissance</td></tr>
    <tr><td><strong>Date de l'acte:</strong></td><td>$act_date</td></tr>
    <tr><td><strong>Côté:</strong></td><td>$act_side</td></tr>
    <tr><td><strong>Acte:</strong></td><td>$act_type</td></tr>
    <tr><td><strong>IMF:</strong></td><td>$imf</td></tr>
    <tr><td><strong>Honoraires:</strong></td><td>$fees</td></tr>
    <tr><td><strong>Nom pharmacie:</strong></td><td>$pharmacie_nom</td></tr>
    <tr><td><strong>Date achat:</strong></td><td>$pharmacie_date</td></tr>
    <tr><td><strong>Montant total pharmacie:</strong></td><td>$montant_total</td></tr>
    <tr><td><strong>Nom médicament:</strong></td><td>$medicament</td></tr>
    </table>
    ";

    $mpdf = new Mpdf();
    $mpdf->WriteHTML($html);

    
    $mpdf->Output('dossier_medical.pdf', 'D'); // 'D' = Download

    exit;
} else {
    echo "❌ Accès non autorisé.";
}
?>