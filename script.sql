-- Création de la base de données
CREATE DATABASE gestion_archives;
USE gestion_archives;

-- Table des utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des archives
CREATE TABLE archives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    file_size INT NOT NULL, -- Taille en octets
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insérer un administrateur par défaut
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$1JcxLkk4dVUiAJNbBcd7M.hquHvQ0igK3y6nsNCtVDTJFpsB19vty', 'admin');
-- Mot de passe : "admin123" (haché avec BCRYPT)