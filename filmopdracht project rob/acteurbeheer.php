<?php
require_once __DIR__ . '/functions.php';

// Database en klassen laden
$db = new Database();
$pdo = $db->getConnection();
$acteur = new Acteur($pdo);

// Bericht voor feedback
$melding = "";

// Acteur toevoegen via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acteurnaam'])) {
    $acteurnaam = trim($_POST['acteurnaam']);
    if (!empty($acteurnaam)) {
        $acteur->voegToe($acteurnaam);
        $melding = "✅ Acteur '$acteurnaam' succesvol toegevoegd!";
    } else {
        $melding = "⚠️ Vul een naam in.";
    }
}

// Alle acteurs ophalen
$alleActeurs = $acteur->alleActeurs();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Acteur Beheer</title>
<link rel="stylesheet" href="robcss.css">
<style>
body { background:#5a46a0; color:white; font-family:Arial; margin:0; }
.navbar { display:flex; justify-content:space-between; align-items:center;
    background:#7a63d1; padding:10px 30px; border-radius:0 0 10px 10px; box-shadow:0 2px 6px rgba(0,0,0,0.3);}
.nav-buttons { display:flex; gap:10px; }
.nav-buttons a { background:#249ea4; color:white; padding:8px 16px; border-radius:10px; text-decoration:none; font-weight:bold; transition:0.2s; }
.nav-buttons a:hover { background:#1e7f82; }
form { background:#150078; padding:20px; border-radius:10px; width:300px; margin:40px auto; }
input, button { width:100%; margin:8px 0; padding:8px; border-radius:5px; border:none; }
button { background:#249ea4; color:white; font-weight:bold; cursor:pointer; }
.table-container { width:80%; margin:20px auto; }
table { width:100%; border-collapse:collapse; }
th, td { padding:10px; border-bottom:1px solid rgba(255,255,255,0.2); text-align:left; }
th { background:#249ea4; }
.melding { text-align:center; font-weight:bold; margin-top:15px; }
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🎬 Filmproject Rob</h2>
    <div class="nav-buttons">
        <a href="filmopdracht project rob.php">Home</a>
        <a href="filmbeheer.php">FilmBeheer</a>
        <a href="acteurbeheer.php" class="active">ActeurBeheer</a>
        <a href="mijninfo.php">Mijn Info</a>
    </div>
</div>

<h2 style="text-align:center;">Acteur toevoegen</h2>

<?php if (!empty($melding)): ?>
    <p class="melding"><?= htmlspecialchars($melding) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Naam acteur:</label>
    <input type="text" name="acteurnaam" required>
    <button type="submit">Opslaan</button>
</form>

<div class="table-container">
    <h2 style="text-align:center;">Bestaande Acteurs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Naam</th>
        </tr>
        <?php foreach ($alleActeurs as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['acteur_id']) ?></td>
            <td><?= htmlspecialchars($a['acteurnaam']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
