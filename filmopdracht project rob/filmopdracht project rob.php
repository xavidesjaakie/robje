<?php
require_once __DIR__ . '/functions.php';

// Database en klassen laden
$db = new Database();
$pdo = $db->getConnection();
$film = new Film($pdo);

// Alle films met gekoppelde acteurs ophalen
$films = $film->alleFilms();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Film Overzicht</title>
    <link rel="stylesheet" href="robcss.css">
    <style>
        /* NAVBAR */
        .navbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            background:#7a63d1;
            padding:10px 30px;
            border-radius:0 0 10px 10px;
            box-shadow:0 2px 6px rgba(0,0,0,0.3);
        }
        .nav-buttons { display:flex; gap:10px; }
        .nav-buttons a {
            background:#249ea4; color:white; padding:8px 16px;
            border-radius:10px; text-decoration:none; font-weight:bold; transition:0.2s; 
        }
        .nav-buttons a:hover { background:#1e7f82; }

        /* FILM GRID */
        .films-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            padding: 20px;
        }

        .film-card {
            position: relative;
            width: 80%; /* Breder dan de oude 220px */
            max-width: 800px;
            height: 220px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            background-color: #150078;
            cursor: pointer;
            transition: transform 0.25s;
        }
        .film-card:hover { transform: scale(1.02); }

        .film-image {
            position: absolute;
            top:0; left:0;
            width:100%; height:100%;
            background-color: #100066;
            background-size: cover;
            background-position: center;
            transition: transform 0.4s ease;
        }
        .film-card:hover .film-image { transform: scale(1.05); }

        .film-title {
            position: absolute;
            bottom: 15px;
            left: 20px;
            z-index: 2;
            font-size: 24px;
            font-weight: bold;
            text-shadow: 0 2px 8px rgba(0,0,0,0.8);
            color: #fff;
        }

        .film-overlay {
            position: absolute;
            top:0; left:0;
            width:100%; height:100%;
            background: rgba(15,0,60,0.88);
            color:#fff;
            padding:25px;
            box-sizing: border-box;
            opacity:0;
            transform: translateY(40px);
            transition: all 0.4s ease;
            display:flex;
            flex-direction: column;
            justify-content: center;
            text-align:left;
            z-index:3;
        }
        .film-card:hover .film-overlay {
            opacity:1;
            transform: translateY(0);
        }

        /* RESPONSIVE */
        @media(max-width:700px) {
            .film-card { width: 95%; height:auto; }
            .film-overlay { padding:15px; text-align:center; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🎬 Filmproject Rob</h2>
    <div class="nav-buttons">
        <a href="filmopdracht project rob.php" class="active">Home</a>
        <a href="filmbeheer.php">FilmBeheer</a>
        <a href="acteurbeheer.php">ActeurBeheer</a>
        <a href="mijninfo.php">Mijn Info</a>
    </div>
</div>

<div class="films-container">
<?php foreach ($films as $filmItem): ?>
    <div class="film-card">
        <div class="film-image" style="background-image:url('images/placeholder.jpg');"></div>
        <div class="film-title"><?= htmlspecialchars($filmItem['filmnaam']) ?></div>
        <div class="film-overlay">
            <p><strong>Genre:</strong> <?= htmlspecialchars($filmItem['genre']) ?></p>
            <div>
                <strong>Acteurs:</strong><br>
                <?php 
                if (!empty($filmItem['acteurs'])) {
                    foreach ($filmItem['acteurs'] as $a) {
                        echo htmlspecialchars($a['naam']) . " als " . htmlspecialchars($a['rol']) . "<br>";
                    }
                } else {
                    echo "<em>Geen acteurs toegevoegd</em>";
                }
                ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
