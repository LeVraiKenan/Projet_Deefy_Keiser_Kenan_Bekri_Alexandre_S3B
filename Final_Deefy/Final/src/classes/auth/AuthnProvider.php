<?php

namespace iutnc\deefy\auth;

use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\exception\AuthnException;
use PDO;

require_once __DIR__ . '/../repository/DeefyRepository.php';
require_once __DIR__ . '/../exception/AuthnException.php';

class AuthnProvider {

    public static function signin(string $email, string $password): void {
        $pdo = DeefyRepository::getInstance()->getConnection();

        $stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['passwd'])) {
            throw new AuthnException("Identifiants invalides.");
        }
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'is_admin' => $user['role'] === 100
        ];
    }

    public static function register(string $email, string $password): void {
        if (strlen($password) < 10) {
            throw new AuthnException("Mot de passe trop court (min 10 caractères).");
        }

        $pdo = DeefyRepository::getInstance()->getConnection();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetchColumn() > 0) {
            throw new AuthnException("Un compte existe déjà avec cet email.");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO user(email, passwd, role) VALUES (:email, :passwd, 1)");
        $stmt->execute([':email' => $email, ':passwd' => $hash]);
    }

    public static function getSignedInUser(): array {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            throw new AuthnException("Aucun utilisateur connecté.");
        }
        return $_SESSION['user'];
    }

    public static function isAdmin(): bool {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user'])) {
            return false;
        }
        
        $userId = $_SESSION['user']['id'];
        
        try {
            $pdo = DeefyRepository::getInstance()->getConnection();
            $stmt = $pdo->prepare("SELECT role FROM user WHERE id = :id");
            $stmt->execute([':id' => $userId]);
            $role = $stmt->fetchColumn();
            
            error_log("Database role for user $userId: " . $role);
            
            return $role >= 100;
        } catch (AuthnException $e) {
            error_log("Error checking admin role: " . $e->getMessage());
            return false;
        }
    }
}