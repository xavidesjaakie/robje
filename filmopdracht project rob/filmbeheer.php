<?php
require_once __DIR__ . '/functions.php';

// Database en klassen
$db = new Database();
$pdo = $db->getConnection();
$film = new Film($pdo);
$acteur = new Acteur($pdo);

// Feedback melding
$melding = "";

// POST: Film toevoegen of bewerken
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $film_id = $_POST['film_id'] ?? null;
    $filmnaam = trim($_POST['filmnaam']);
    $genre = trim($_POST['genre']);
    $acteur_ids = $_POST['acteur_id'] ?? [];
    $rollen = $_POST['rol'] ?? [];

    if (!empty($filmnaam) && !empty($genre)) {
        if ($film_id) {
            $film->updateFilm($film_id, $filmnaam, $genre, $acteur_ids, $rollen);
            $melding = "✅ Film bijgewerkt!";
        } else {
            $film->voegToe($filmnaam, $genre, $acteur_ids, $rollen);
            $melding = "🎬 Nieuwe film toegevoegd!";
        }
    } else {
        $melding = "⚠️ Vul alle verplichte velden in!";
    }
}

// Data ophalen
$alleActeurs = $acteur->alleActeurs();
$films = $film->alleFilms();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Film Beheer</title>
<link rel="stylesheet" href="robcss.css">
<script>
// Formulier tonen/verbergen
function toggleForm() {
    const form = document.getElementById('aanmaak-form');
    form.style.display = (form.style.display === 'block') ? 'none' : 'block';
}

// Bewerkformulier per film tonen
function toggleBewerk(id) {
    const blok = document.getElementById('bewerk-' + id);
    blok.style.display = (blok.style.display === 'block') ? 'none' : 'block';
}

// Acteurveld toevoegen dynamisch
function voegActeurToe(containerId) {
    const container = document.getElementById(containerId);
    const div = document.createElement('div');
    div.className = 'acteur-selectie';
    let options = '';
    <?php foreach($alleActeurs as $a): ?>
        options += `<option value="<?= $a['acteur_id'] ?>"><?= htmlspecialchars($a['acteurnaam']) ?></option>`;
    <?php endforeach; ?>
    div.innerHTML = `
        <select name="acteur_id[]" required>
            <option value="">-- Kies acteur --</option>
            ${options}
        </select>
        <input type="text" name="rol[]" placeholder="Rol (bijv. Hoofdrol)" required>
        <button type="button" onclick="this.parentElement.remove()">❌</button>
    `;
    container.appendChild(div);
}
</script>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🎬 Filmproject Rob</h2>
    <div class="nav-buttons">
        <a href="filmopdracht project rob.php">Home</a>
        <a href="filmbeheer.php" class="active">FilmBeheer</a>
        <a href="acteurbeheer.php">ActeurBeheer</a>
        <a href="mijninfo.php">Mijn Info</a>
    </div>
</div>

<?php if($melding): ?>
    <p class="melding"><?= htmlspecialchars($melding) ?></p>
<?php endif; ?>

<!-- Aanmaak knop -->
<div class="beheer-header">
    <button class="btn" onclick="toggleForm()">➕ Nieuwe Film</button>
</div>

<!-- Aanmaakformulier -->
<div id="aanmaak-form" style="display:none;">
    <form method="POST">
        <label>Filmnaam:</label>
        <input type="text" name="filmnaam" required>
        <label>Genre:</label>
        <input type="text" name="genre" required>

        <h3>Acteurs</h3>
        <div id="acteurs-container">
            <div class="acteur-selectie">
                <select name="acteur_id[]" required>
                    <option value="">-- Kies acteur --</option>
                    <?php foreach($alleActeurs as $a): ?>
                        <option value="<?= $a['acteur_id'] ?>"><?= htmlspecialchars($a['acteurnaam']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="rol[]" placeholder="Rol" required>
                <button type="button" onclick="this.parentElement.remove()">❌</button>
            </div>
        </div>
        <button type="button" onclick="voegActeurToe('acteurs-container')">+ Acteur toevoegen</button>
        <button type="submit" class="btn">💾 Opslaan</button>
    </form>
</div>

<!-- Films blokken -->
<div class="films-container">
    <?php foreach($films as $f): ?>
        <div class="film-card">
            <div class="film-image" style="background-image:url('images/placeholder.jpg');"></div>
            <div class="film-title"><?= htmlspecialchars($f['filmnaam']) ?></div>
            <div class="film-overlay">
                <h2><?= htmlspecialchars($f['filmnaam']) ?></h2>
                <p><strong>Genre:</strong> <?= htmlspecialchars($f['genre']) ?></p>
                <div>
                    <strong>Acteurs:</strong><br>
                    <?php
                    if(!empty($f['acteurs'])) {
                        foreach($f['acteurs'] as $a) {
                            echo htmlspecialchars($a['naam'])." als ".htmlspecialchars($a['rol'])."<br>";
                        }
                    } else {
                        echo "<em>Geen acteurs gekoppeld</em>";
                    }
                    ?>
                </div>
                <button class="btn" onclick="toggleBewerk(<?= $f['film_id'] ?>)">✏️ Bewerk</button>
            </div>
        </div>

        <!-- Bewerkformulier -->
        <div id="bewerk-<?= $f['film_id'] ?>" class="bewerk-blok" style="display:none;">
            <form method="POST">
                <input type="hidden" name="film_id" value="<?= $f['film_id'] ?>">
                <label>Filmnaam:</label>
                <input type="text" name="filmnaam" value="<?= htmlspecialchars($f['filmnaam']) ?>" required>
                <label>Genre:</label>
                <input type="text" name="genre" value="<?= htmlspecialchars($f['genre']) ?>" required>

                <h3>Acteurs</h3>
                <div id="acteurs-container-<?= $f['film_id'] ?>">
                    <?php if(!empty($f['acteurs'])): ?>
                        <?php foreach($f['acteurs'] as $a): ?>
                        <div class="acteur-selectie">
                            <select name="acteur_id[]" required>
                                <option value="">-- Kies acteur --</option>
                                <?php foreach($alleActeurs as $opt): ?>
                                    <option value="<?= $opt['acteur_id'] ?>" <?= ($opt['acteur_id']==$a['id'])?'selected':'' ?>>
                                        <?= htmlspecialchars($opt['acteurnaam']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="rol[]" value="<?= htmlspecialchars($a['rol']) ?>" required>
                            <button type="button" onclick="this.parentElement.remove()">❌</button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="acteur-selectie">
                            <select name="acteur_id[]" required>
                                <option value="">-- Kies acteur --</option>
                                <?php foreach($alleActeurs as $opt): ?>
                                    <option value="<?= $opt['acteur_id'] ?>"><?= htmlspecialchars($opt['acteurnaam']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="rol[]" placeholder="Rol" required>
                            <button type="button" onclick="this.parentElement.remove()">❌</button>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="button" onclick="voegActeurToe('acteurs-container-<?= $f['film_id'] ?>')">+ Acteur toevoegen</button>
                <div style="margin-top:10px;">
                    <button type="submit" class="btn">💾 Opslaan</button>
                    <button type="button" class="btn-secondary" onclick="toggleBewerk(<?= $f['film_id'] ?>)">Annuleren</button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
