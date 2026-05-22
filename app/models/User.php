<?php

class User
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create($data)
    {
        $sql = "INSERT INTO users
                (
                    name,
                    email,
                    password,
                    verification_token
                )
                VALUES
                (
                    :name,
                    :email,
                    :password,
                    :token
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':password' => password_hash(
                                $data['password'],
                                PASSWORD_DEFAULT
                            ),
            ':token'    => $data['token']
        ]);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email=:email");
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyEmail($token)
    {
        $sql = "UPDATE users
                SET
                    email_verified = 1,
                    verification_token = NULL
                WHERE verification_token = :token";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':token' => $token
        ]);
    }

    // =========================================================================
    // REMEMBER ME ENGINE METHODS (Missing methods causing your fatal error)
    // =========================================================================

    /**
     * Store a new long-lived session token in the user_tokens table
     */
    public function storeRememberToken($selector, $hashedValidator, $userId, $expiry)
    {
        $sql = "INSERT INTO user_tokens (selector, hashed_validator, user_id, expires) 
                VALUES (:selector, :hashed_validator, :user_id, :expires)";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':selector'         => $selector,
            ':hashed_validator' => $hashedValidator,
            ':user_id'          => $userId,
            ':expires'          => $expiry
        ]);
    }

    /**
     * Find a token configuration by its public selector string
     */
    public function findTokenBySelector($selector)
    {
        $sql = "SELECT id, selector, hashed_validator, user_id, expires 
                FROM user_tokens 
                WHERE selector = :selector 
                LIMIT 1";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':selector' => $selector]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Delete a single session token (Used during a standard logout)
     */
    public function deleteTokenBySelector($selector)
    {
        $sql = "DELETE FROM user_tokens WHERE selector = :selector";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':selector' => $selector]);
    }

    /**
     * Delete all session tokens for a user (Security flush)
     */
    public function deleteAllTokensForUser($userId)
    {
        $sql = "DELETE FROM user_tokens WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId]);
    }

    /**
     * Store a secure password reset token window for an email
     */
    public function setResetToken($email, $token, $expiresAt)
    {
        $sql = "UPDATE users 
                SET reset_token = :token, reset_expires_at = :expires 
                WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':token'   => $token,
            ':expires' => $expiresAt,
            ':email'   => $email
        ]);
    }

    /**
     * Find an active, non-expired user record via token match
     */
    public function findUserByResetToken($token)
    {
        $sql = "SELECT id FROM users 
                WHERE reset_token = :token 
                AND reset_expires_at > NOW() 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update password hash and wipe the temporary token variables
     */
    public function updatePasswordAndClearToken($userId, $newPassword)
    {
        $sql = "UPDATE users 
                SET password = :password, reset_token = NULL, reset_expires_at = NULL 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id'       => $userId
        ]);
    }
}