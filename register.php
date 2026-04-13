<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    
    if (!$username || !$email || !$password || !$confirm) {
        $message = "❌ Veuillez remplir tous les champs.";
    } elseif ($password !== $confirm) {
        $message = "❌ Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 6) {
        $message = "❌ Le mot de passe doit comporter au moins 6 caractères.";
    } else {
        
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        if ($check->rowCount() > 0) {
            $message = "❌ Email déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $message = "✅ Inscription réussie ! <a href='signin.html'>Se connecter</a>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Inscription - Espace TT</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #6ee7b7, #3b82f6); color: #f0f9ff; margin: 0; padding: 0; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
    .signup-container { background: rgba(59, 130, 246, 0.85); padding: 40px 50px; border-radius: 16px; box-shadow: 0 12px 30px rgba(14, 165, 233, 0.7); width: 350px; text-align: center; }
    h1 { margin-bottom: 30px; font-size: 2rem; text-shadow: 0 1px 3px rgba(0,0,0,0.3); }
    .msg { margin-bottom: 18px; font-size: 1rem; color: #fff; font-weight: 600; }
    label { display: block; text-align: left; margin-bottom: 8px; font-weight: 600; font-size: 1rem; color: #e0f2fe; }
    input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px 15px; margin-bottom: 20px; border-radius: 8px; border: none; font-size: 1rem; }
    input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus { outline: 2px solid #7dd3fc; background-color: #f0f9ff; color: #222; }
    .btn { width: 100%; padding: 15px; font-size: 18px; background: linear-gradient(135deg, #22d3ee, #3b82f6); color: white; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 6px 15px rgba(14, 165, 233, 0.6); transition: background 0.4s ease, transform 0.3s ease, box-shadow 0.3s ease; font-weight: 600; user-select: none; }
    .btn:hover, .btn:focus { background: linear-gradient(135deg, #3b82f6, #0284c7); box-shadow: 0 10px 25px rgba(3, 105, 161, 0.8); transform: translateY(-3px); outline: none; }
    .footer-link { margin-top: 20px; font-size: 0.9rem; color: #bae6fd; cursor: pointer; text-decoration: underline; }
    .footer-link:hover { color: #dbeafe; }
  </style>
</head>
<body>
  <div class="signup-container">
    <h1>Inscription</h1>
    <?php if (!empty($message)): ?>
      <div class="msg"><?= $message ?></div>
    <?php endif; ?>
    <form action="register.php" method="post" autocomplete="off">
      <label for="username">Nom d'utilisateur</label>
      <input type="text" id="username" name="username" placeholder="Choisissez un nom d'utilisateur" required />

      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" placeholder="Entrez votre e-mail" required />

      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" placeholder="Choisissez un mot de passe" required />

      <label for="confirm_password">Confirmer le mot de passe</label>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmez votre mot de passe" required />

      <button type="submit" class="btn">S'inscrire</button>
    </form>
    <div class="footer-link" onclick="location.href='signin.html'">Retour à la connexion</div>
  </div>
</body>
</html>