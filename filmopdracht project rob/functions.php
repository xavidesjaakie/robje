<?php
class Database {
    private $host = "localhost";
    private $dbname = "film project";
    private $user = "root";
    private $pass = "";
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname};charset=utf8", $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database verbinding mislukt: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->pdo;
    }
}

class Acteur {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function voegToe($naam) {
        $stmt = $this->pdo->prepare("INSERT INTO acteur (acteurnaam) VALUES (:naam)");
        $stmt->execute([':naam' => $naam]);
    }

    public function alleActeurs() {
        $stmt = $this->pdo->query("SELECT acteur_id, acteurnaam FROM acteur ORDER BY acteurnaam");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

class Film {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function voegToe($naam, $genre) {
        $stmt = $this->pdo->prepare("INSERT INTO film (filmnaam, genre) VALUES (:naam, :genre)");
        $stmt->execute([':naam' => $naam, ':genre' => $genre]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $naam, $genre) {
        $stmt = $this->pdo->prepare("UPDATE film SET filmnaam=:naam, genre=:genre WHERE film_id=:id");
        $stmt->execute([':naam' => $naam, ':genre' => $genre, ':id' => $id]);
    }

    public function koppelActeur($filmId, $acteurId, $rol) {
        // Controleer of de koppeling al bestaat
        $check = $this->pdo->prepare("SELECT COUNT(*) FROM film_acteur WHERE film_id = :f AND acteur_id = :a");
        $check->execute([':f' => $filmId, ':a' => $acteurId]);
        if ($check->fetchColumn() > 0) {
            $stmt = $this->pdo->prepare("UPDATE film_acteur SET rol=:r WHERE film_id=:f AND acteur_id=:a");
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO film_acteur (film_id, acteur_id, rol) VALUES (:f, :a, :r)");
        }
        $stmt->execute([':f' => $filmId, ':a' => $acteurId, ':r' => $rol]);
    }

    public function alleFilms() {
        $sql = "
            SELECT f.film_id, f.filmnaam, f.genre, a.acteur_id, a.acteurnaam, fa.rol
            FROM film f
            LEFT JOIN film_acteur fa ON f.film_id = fa.film_id
            LEFT JOIN acteur a ON fa.acteur_id = a.acteur_id
            ORDER BY f.film_id, a.acteurnaam
        ";
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $films = [];
        foreach ($result as $row) {
            $fid = $row['film_id'];
            if (!isset($films[$fid])) {
                $films[$fid] = [
                    'film_id' => $fid,
                    'filmnaam' => $row['filmnaam'],
                    'genre' => $row['genre'],
                    'acteurs' => []
                ];
            }
            if (!empty($row['acteur_id'])) {
                $films[$fid]['acteurs'][] = [
                    'id' => $row['acteur_id'],
                    'naam' => $row['acteurnaam'],
                    'rol' => $row['rol']
                ];
            }
        }
        return $films;
    }

    public function filmsVanActeur($acteurId) {
        $stmt = $this->pdo->prepare("
            SELECT f.filmnaam, f.genre, fa.rol, a.acteurnaam
            FROM acteur a
            LEFT JOIN film_acteur fa ON a.acteur_id = fa.acteur_id
            LEFT JOIN film f ON fa.film_id = f.film_id
            WHERE a.acteur_id = :id
        ");
        $stmt->execute([':id' => $acteurId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
