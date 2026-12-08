<?php

namespace app\models;

/**
 * Modèle pour la gestion des utilisateurs
 * Auteur : Ranton1704 (ETU 4242)
 */
class UserModel extends Model
{
    protected string $table = 'users';
    protected bool $softDelete = true;

    /**
     * Crée un nouvel utilisateur avec mot de passe haché
     */
    public function register(array $data): int
    {
        return $this->create([
            'email' => trim((string) $data['email']),
            'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            'role' => 'user',
            'nom' => trim((string) $data['nom']),
            'prenom' => trim((string) $data['prenom']),
            'actif' => 1
        ]);
    }

    /**
     * Vérifie les identifiants de connexion
     */
    public function login(string $email, string $password): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND actif = 1 AND deleted_at IS NULL";
        $user = $this->fetchOne($sql, [$email]);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Supprimer le hash du tableau avant de retourner
            unset($user['password_hash']);
            return $user;
        }
        
        return null;
    }

    /**
     * Récupère un utilisateur par email
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->fetchOne($sql, [$email]);
    }

    /**
     * Vérifie si l'email existe déjà
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        return $this->db->fetchField($sql, $params) > 0;
    }

    public function validateProfile(array $data, int $userId): array
    {
        $errors = [];
        $nom = trim((string) ($data['nom'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        if ($nom === '') {
            $errors['nom'] = 'Le nom est requis';
        } elseif (strlen($nom) > 100) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 100 caractères';
        }

        if ($email === '') {
            $errors['email'] = 'L’email est requis';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L’email n’est pas valide';
        } elseif (strlen($email) > 255) {
            $errors['email'] = 'L’email ne peut pas dépasser 255 caractères';
        } elseif ($this->emailExists($email, $userId)) {
            $errors['email'] = 'Cet email est déjà utilisé';
        }

        return $errors;
    }

    public function updateProfile(int $id, string $nom, string $email): bool
    {
        $statement = $this->db->runQuery(
            "UPDATE {$this->table} SET nom = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL",
            [trim($nom), trim($email), $id]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Met à jour le mot de passe
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE {$this->table} SET password_hash = ? WHERE {$this->primaryKey} = ?";
        $statement = $this->db->runQuery($sql, [$passwordHash, $id]);
        return $statement->rowCount() > 0;
    }

    /**
     * Change le rôle d'un utilisateur
     */
    public function changeRole(int $id, string $role): bool
    {
        $sql = "UPDATE {$this->table} SET role = ? WHERE {$this->primaryKey} = ?";
        $statement = $this->db->runQuery($sql, [$role, $id]);
        return $statement->rowCount() > 0;
    }

    /**
     * Désactive un utilisateur
     */
    public function deactivate(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET actif = 0 WHERE {$this->primaryKey} = ?";
        $statement = $this->db->runQuery($sql, [$id]);
        return $statement->rowCount() > 0;
    }

    /**
     * Active un utilisateur
     */
    public function activate(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET actif = 1 WHERE {$this->primaryKey} = ?";
        $statement = $this->db->runQuery($sql, [$id]);
        return $statement->rowCount() > 0;
    }

    /**
     * Génère un token de réinitialisation de mot de passe
     */
    public function generateResetToken(string $email): ?string
    {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return null;
        }
        
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 heure
        
        $sql = "UPDATE {$this->table} SET reset_token = ?, reset_token_expires = ? WHERE id = ?";
        $this->db->runQuery($sql, [$token, $expiresAt, $user['id']]);
        
        return $token;
    }

    /**
     * Réinitialise le mot de passe avec un token
     */
    public function resetPassword(string $token, string $newPassword): bool
    {
        $sql = "SELECT id FROM {$this->table} 
                WHERE reset_token = ? AND reset_token_expires > datetime('now') AND deleted_at IS NULL";
        
        $user = $this->fetchOne($sql, [$token]);
        
        if (!$user) {
            return false;
        }
        
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $sql = "UPDATE {$this->table} 
                SET password_hash = ?, reset_token = NULL, reset_token_expires = NULL 
                WHERE id = ?";
        
        $statement = $this->db->runQuery($sql, [$passwordHash, $user['id']]);

        return $statement->rowCount() > 0;
    }

    /**
     * Vérifie si un token de réinitialisation est valide
     */
    public function validateResetToken(string $token): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE reset_token = ? AND reset_token_expires > datetime('now') AND deleted_at IS NULL";
        
        return $this->db->fetchField($sql, [$token]) > 0;
    }
}
