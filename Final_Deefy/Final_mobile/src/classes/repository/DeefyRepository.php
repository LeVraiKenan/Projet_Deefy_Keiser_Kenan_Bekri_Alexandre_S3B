<?php

namespace iutnc\deefy\repository;
use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AudioTrack;

use PDO;

class DeefyRepository {

    private static array $config;
    private static ?DeefyRepository $instance = null;
    private PDO $pdo;

    public static function setConfig(string $file): void {
        self::$config = parse_ini_file($file);
    }

    public static function getInstance(): DeefyRepository {
        if (self::$instance === null) {
            self::$instance = new DeefyRepository();
        }
        return self::$instance;
    }

    private function __construct() {
        $host = self::$config['host'];
        $db = self::$config['database'];
        $user = self::$config['user'];
        $pass = self::$config['password'];
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8";

        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }

    public function findAllPlaylists(): array {
        $stmt = $this->pdo->query("SELECT id, nom FROM playlist");
        $res = [];

        while ($row = $stmt->fetch()) {
            $pl = new Playlist($row['nom']);
            $pl->id = $row['id'];
            $res[] = $pl;
        }

        return $res;
    }

    public function findAllTracks(): array {
        $stmt = $this->pdo->query("SELECT id, titre, artiste_album, cover_file, filename FROM track WHERE type = 'A'");
        $res = [];

        while ($row = $stmt->fetch()) {
            $tr = new AudioTrack($row['titre'], $row['filename']);
            $tr->id = $row['id'];
            $tr->setArtist($row['artiste_album']);
            $tr->setCoverFile($row['cover_file'] ?? '');
            $res[] = $tr;
        }

        return $res;
    }

    public function findTracksByPlaylistId(int $idPlaylist): array {
        $stmt = $this->pdo->prepare("
            SELECT track.id, track.titre, track.filename, track.artiste_album, track.duree, track.cover_file
            FROM track
            INNER JOIN playlist2track ON track.id = playlist2track.id_track
            WHERE playlist2track.id_pl = :id
            ORDER BY playlist2track.no_piste_dans_liste
        ");
        $stmt->execute([':id' => $idPlaylist]);

        $res = [];

        while ($row = $stmt->fetch()) {
            $tr = new AudioTrack($row['titre'], $row['filename']);
            $tr->id = $row['id'];
            $tr->setArtist($row['artiste_album'] ?? '');
            $tr->setDuree($row['duree'] ?? 0);
            $tr->setCoverFile($row['cover_file'] ?? '');
            $res[] = $tr;
        }

        return $res;
    }

    public function savePlaylist(Playlist $pl,  int $userId): void {
        $stmt = $this->pdo->prepare("INSERT INTO playlist(nom) VALUES (:nom)");
        $stmt->execute([':nom' => $pl->getName()]);
        $pl->id = $this->pdo->lastInsertId();

        $link = $this->pdo->prepare("INSERT INTO user2playlist(id_user, id_pl) VALUES (:uid, :id)");
        $link->execute([':uid' => $userId, ':id' => $pl->id]);
    }

    public function saveTrack(AudioTrack $t): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO track(titre, genre, duree, filename, type, artiste_album, titre_album, annee_album, numero_album, auteur_podcast, date_posdcast, cover_file)
            VALUES (:titre, :genre, :duree, :filename, 'A', :artist, NULL, NULL, NULL, NULL, NULL, :cover_file)
        ");

        $stmt->execute([
            ':titre' => $t->getTitle(),
            ':genre' => $t->genre ?? '',
            ':duree' => $t->getDuree(),
            ':filename' => $t->getNomFichier(),
            ':artist' => $t->getArtist(),
            ':cover_file' => $t->getcoverFile()
        ]);

        $t->id = $this->pdo->lastInsertId();
    }

    public function addTrackToPlaylist(int $idTrack, int $idPlaylist, int $position): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO playlist2track(id_pl, id_track, no_piste_dans_liste)
            VALUES (:pl, :track, :pos)
        ");
        $stmt->execute([
            ':pl' => $idPlaylist,
            ':track' => $idTrack,
            ':pos' => $position
        ]);
    }

    public function findPlaylistById(int $id): ?Playlist {
        $stmt = $this->pdo->prepare("SELECT id, nom FROM playlist WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        $pl = new Playlist($row['nom']);
        $pl->id = $row['id'];

        $tracks = $this->findTracksByPlaylistId($id);
        foreach ($tracks as $t) {
            $pl->addTrack($t);
        }

        return $pl;
    }
}