<section class="input-section" style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:70vh;">
    <div style="width:100%;max-width:500px;padding:40px 32px;background:white;border-radius:18px;box-shadow:0 8px 24px rgba(0,0,0,0.11);">
        <h2 style="text-align:center;margin-bottom:28px;color:#004aad;font-size:2rem;">Saisir un nouveau dossier médical</h2>
        <form action="submit_form.php" method="POST" style="display:flex;flex-direction:column;gap:14px;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Nom & Prénom</label>
            <input type="text" name="adherent_name" required style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Numéro de police</label>
            <input type="text" name="police_number" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Code d’adhérent</label>
            <input type="text" name="code_adh" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Adresse / Société</label>
            <input type="text" name="adresse" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Nom malade</label>
            <input type="text" name="malade_name" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Date de naissance du malade</label>
            <input type="date" name="birth_date" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Date de l'acte</label>
            <input type="date" name="act_date" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Côté</label>
            <input type="text" name="act_side" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Acte</label>
            <input type="text" name="act_type" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">IMF</label>
            <input type="text" name="imf" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Honoraires</label>
            <input type="number" name="fees" step="0.01" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Nom pharmacie</label>
            <input type="text" name="pharmacy_name" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Date achat</label>
            <input type="date" name="pharmacy_date" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Montant total pharmacie</label>
            <input type="number" name="pharm_total" step="0.01" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <label style="font-weight:600;color:#004aad;text-align:left;">Nom médicament</label>
            <input type="text" name="medicament" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
            <button type="submit" class="btn green" style="margin-top:18px;background:#28a745;color:white;border:none;border-radius:8px;padding:12px;font-size:1.1rem;cursor:pointer;">Enregistrer</button>
        </form>
    </div>
</section>