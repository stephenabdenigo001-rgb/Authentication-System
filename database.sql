CREATE DATABASE IF NOT EXISTS auth_system;
USE auth_system;

-- 1. Your existing users table remains exactly as it is
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(255) NULL,
    reset_token VARCHAR(255) NULL,
    reset_token_expiry DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Add this brand new table right below it
CREATE TABLE user_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    selector CHAR(12) NOT NULL,
    hashed_validator CHAR(64) NOT NULL,
    user_id INT NOT NULL,
    expires DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- The FOREIGN KEY links this table to your users table.
    -- ON DELETE CASCADE ensures that if a user deletes their account, 
    -- all their active login sessions are cleaned up automatically.
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    -- Indexing the selector makes database lookups lightning fast on page loads
    INDEX (selector)
);

ALTER TABLE users 
ADD reset_token VARCHAR(64) NULL DEFAULT NULL,
ADD reset_expires_at DATETIME NULL DEFAULT NULL;