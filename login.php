<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nom'];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "❌ Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion - Espace TT</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #8b5cf6, #4c1d95); color: #f0e9ff; margin: 0; padding: 0; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
    .signin-container { background: rgba(107, 33, 168, 0.85); padding: 40px 50px; border-radius: 16px; box-shadow: 0 12px 30px rgba(124, 58, 237, 0.7); width: 350px; text-align: center; }
    h1 { margin-bottom: 30px; font-size: 2rem; text-shadow: 0 1px 3px rgba(0,0,0,0.3); }
    .msg { margin-bottom: 18px; font-size: 1rem; color: #fff; font-weight: 600; }
    label { display: block; text-align: left; margin-bottom: 8px; font-weight: 600; font-size: 1rem; }
    input[type="email"], input[type="password"] { width: 100%; padding: 12px 15px; margin-bottom: 20px; border-radius: 8px; border: none; font-size: 1rem; }
    input[type="email"]:focus, input[type="password"]:focus { outline: 2px solid #a78bfa; background-color: #f8f7ff; color: #222; }
    .btn { width: 100%; padding: 15px; font-size: 18px; background: linear-gradient(135deg, #a78bfa, #7c3aed); color: white; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 6px 15px rgba(124, 58, 237, 0.6); transition: background 0.4s ease, transform 0.3s ease, box-shadow 0.3s ease; font-weight: 600; user-select: none; }
    .btn:hover, .btn:focus { background: linear-gradient(135deg, #7c3aed, #5b21b6); box-shadow: 0 10px 25px rgba(92, 33, 182, 0.8); transform: translateY(-3px); outline: none; }
    .footer-link { margin-top: 20px; font-size: 0.9rem; color: #d8b4fe; cursor: pointer; text-decoration: underline; }
    .footer-link:hover { color: #ede9fe; }
  </style>
</head>
<body>
  <div class="signin-container">
    <h1>Connexion</h1>
    <?php if (!empty($message)): ?>
      <div class="msg"><?= $message ?></div>
    <?php endif; ?>
    <form action="login.php" method="post" autocomplete="off">
      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" placeholder="Entrez votre e-mail" required />

      <label for="mot_de_passe">Mot de passe</label>
      <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Entrez votre mot de passe" required />

      <button type="submit" class="btn">Se connecter</button>
      <button type="button" class="btn" style="background: linear-gradient(135deg, #6ee7b7, #3b82f6); margin-top: 12px;" onclick="location.href='register.php'">S'inscrire</button>
    </form>
    <div class="footer-link" onclick="location.href='index.html'">Retour à l'accueil</div>
  </div>
</body>
</html>