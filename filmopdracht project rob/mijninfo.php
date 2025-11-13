<?php
require_once __DIR__ . '/functions.php';

// Database laden
$db = new Database();
$pdo = $db->getConnection();

// Klassen aanmaken met PDO
$acteur = new Acteur($pdo);
$film = new Film($pdo);

// Ophalen van alle acteurs (voor dropdown)
$acteurs = $acteur->alleActeurs();

// Als een acteur gekozen is, haal de films op waarin hij/zij speelt
$filmsVanActeur = [];
if (isset($_POST['acteur_id']) && !empty($_POST['acteur_id'])) {
    $acteurId = $_POST['acteur_id'];
    $filmsVanActeur = $film->filmsVanActeur($acteurId);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn Info - Filmproject Rob</title>
    <link rel="stylesheet" href="robcss.css">
    <style>
        body { background:#5a46a0; color:white; font-family:Arial; margin:0; }
        .navbar { display:flex; justify-content:space-between; align-items:center;
            background:#7a63d1; padding:10px 30px; border-radius:0 0 10px 10px;
            box-shadow:0 2px 6px rgba(0,0,0,0.3);}
        .nav-buttons { display:flex; gap:10px; }
        .nav-buttons a { background:#249ea4; color:white; padding:8px 16px;
            border-radius:10px; text-decoration:none; font-weight:bold; transition:0.2s; }
        .nav-buttons a:hover { background:#1e7f82; }
        .content { padding:40px; text-align:center; }
        form { margin-bottom:40px; }
        select { padding:8px; border-radius:8px; border:none; font-size:15px; }
        button { background:#249ea4; border:none; padding:8px 15px;
            border-radius:8px; color:white; cursor:pointer; font-weight:bold; }
        button:hover { background:#1e7f82; }
        table { margin:0 auto; border-collapse:collapse; background:#150078; border-radius:10px; overflow:hidden; }
        th, td { padding:12px 20px; border-bottom:1px solid rgba(255,255,255,0.2); }
        th { background:#249ea4; }
    </style>
</head>
<body>

<!-- Navigatie -->
<div class="navbar">
    <h2>🎬 Filmproject Rob</h2>
    <div class="nav-buttons">
        <a href="filmopdracht project rob.php">Home</a>
        <a href="filmbeheer.php">FilmBeheer</a>
        <a href="acteurbeheer.php">ActeurBeheer</a>
        <a href="mijninfo.php" class="active">Mijn Info</a>
    </div>
</div>

<div class="content">
    <h2>Bekijk films per acteur</h2>

    <form method="POST">
        <label for="acteur_id">Kies een acteur:</label>
        <select name="acteur_id" id="acteur_id" required>
            <option value="">-- Selecteer acteur --</option>
            <?php foreach ($acteurs as $a): ?>
                <option value="<?= $a['acteur_id'] ?>" 
                    <?= (isset($_POST['acteur_id']) && $_POST['acteur_id'] == $a['acteur_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['acteurnaam']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Toon films</button>
    </form>

    <?php if (!empty($filmsVanActeur)): ?>
        <h3>Films van <?= htmlspecialchars($filmsVanActeur[0]['acteurnaam']) ?>:</h3>
        <table>
            <tr>
                <th>Filmnaam</th>
                <th>Genre</th>
                <th>Rol</th>
            </tr>
            <?php foreach ($filmsVanActeur as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f['filmnaam']) ?></td>
                    <td><?= htmlspecialchars($f['genre']) ?></td>
                    <td><?= htmlspecialchars($f['rol']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif (isset($_POST['acteur_id'])): ?>
        <p><em>Deze acteur speelt (nog) in geen enkele film.</em></p>
    <?php endif; ?>
</div>

</body>
</html>
