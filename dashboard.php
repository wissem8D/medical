<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Espace TT - Formulaire Médical</title>
    <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family: 'Poppins', Arial, sans-serif;}
        body {background-color:#f5f5f5;}
        .container {display:flex; flex-direction:row-reverse; height:100vh;}
        .sidebar {
            width: 220px;
            background: linear-gradient(180deg, #bae9ffff, #00aaff);
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width:220px;
        }
        .sidebar .logo img {width:100%;margin-bottom:20px;}
        .sidebar nav.top-menu a {
            display:block;
            padding:10px;
            color:white;
            text-decoration:none;
            border-radius:4px;
            margin-bottom:8px;
            transition:background 0.3s;
            text-align:right;
        }
        .sidebar nav.top-menu a:hover {background:rgba(255,255,255,0.2);}
        .sidebar .bottom-menu {
            margin-top:40px;
            display:flex;
            flex-direction:column;
            align-items:flex-start;
        }
        .sidebar .bottom-menu form,
        .sidebar .bottom-menu a {margin-bottom:8px;}
        .sidebar .bottom-menu button,
        .sidebar .bottom-menu a {
            background: rgba(255,255,255,0.1);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 18px;
            cursor: pointer;
            font-size: 15px;
            text-align: left;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            min-width: 100px;
        }
        .sidebar .bottom-menu button:hover,
        .sidebar .bottom-menu a:hover {background: rgba(255,255,255,0.25);}
        .main-content {flex:1; padding:20px; background-color:white; overflow-y:auto;}
        header h1 { color: #004aad; margin-bottom: 25px; text-align:right;}
        
    </style>
</head>
<body>
    <div class="container">
        
        <aside class="sidebar">
            <div>
                <div class="logo">
                <img src="tt.png" alt="Logo" style="max-width:100px; height:auto;">                </div>
                <nav class="top-menu">
                    <a href="dashboard.php?page=dashboard">Tableau de bord</a>
                    <a href="dashboard.php?page=input">Saisie dossier</a>
                </nav>
            </div>
            <div class="bottom-menu">
                <a href="profile.php">Profil</a>
                <a href="settings.php">Paramètres</a>
                <form action="index.html" method="post" style="display:inline;">
                    <button type="submit">Déconnexion</button>
                </form>
            </div>
        </aside>
        <main class="main-content">
          
            <?php
                if ($page === 'dashboard') {
                    include 'table_view.php';
                } elseif ($page === 'input') {
                    include 'input_form.php';
                }
            ?>
        </main>
    </div>
</body>
</html>