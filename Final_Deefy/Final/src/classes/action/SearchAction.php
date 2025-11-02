<?php
namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\repository\DeefyRepository;

class SearchAction extends Action {
    public function execute(): string {
        header('Content-Type: application/json');
        
        try {
            $user = AuthnProvider::getSignedInUser();
            $query = $_GET['q'] ?? '';
            
            if (strlen($query) < 2) {
                return json_encode([]);
            }
            
            $repo = DeefyRepository::getInstance();
            $pdo = $repo->getConnection();
            $results = [];
            
            $stmt = $pdo->prepare("
                SELECT id, nom 
                FROM playlist 
                WHERE nom LIKE :query
                LIMIT 10
            ");
            $stmt->execute([':query' => '%' . $query . '%']);
            
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $results[] = [
                    'type' => 'playlist',
                    'id' => $row['id'],
                    'name' => $row['nom'],
                    'description' => 'Playlist'
                ];
            }
            
            return json_encode($results);
            
        } catch (\Exception $e) {
            return json_encode(['error' => $e->getMessage()]);
        }
    }
}