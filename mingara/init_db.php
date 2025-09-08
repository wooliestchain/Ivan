<?php
try {
    $db = new PDO("sqlite:database.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Création des tables
    $db->exec("
        CREATE TABLE IF NOT EXISTS role (
            role_id INTEGER PRIMARY KEY AUTOINCREMENT,
            role_name TEXT NOT NULL UNIQUE
        );

        CREATE TABLE IF NOT EXISTS user (
            user_id INTEGER PRIMARY KEY AUTOINCREMENT,
            prenom TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            mdp TEXT NOT NULL,
            has_access INTEGER NOT NULL DEFAULT 0,
            role_id INTEGER NOT NULL,
            FOREIGN KEY (role_id) REFERENCES role(role_id)
        );
    ");

    // Insert roles si vides
    $db->exec("INSERT OR IGNORE INTO role (role_id, role_name) VALUES (1, 'admin'), (2, 'user')");

    // Insert admin si absent
    $stmt = $db->prepare("SELECT COUNT(*) FROM user WHERE email = :email");
    $stmt->execute([':email' => 'admin@example.com']);
    if ($stmt->fetchColumn() == 0) {
        $db->prepare("INSERT INTO user (prenom, email, mdp, has_access, role_id) 
                      VALUES ('Admin', 'admin@example.com', 'admin123', 1, 1)")
           ->execute();
    }

    echo "Base initialisée avec succès ✅";
} catch (PDOException $e) {
    echo "Erreur DB : " . $e->getMessage();
}
