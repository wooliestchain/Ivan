<?php
session_start();

try {
    $db = new PDO("sqlite:database.db"); // Ton fichier SQLite
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST["email"];
        $mdp   = $_POST["mdp"];

        // Vérifier si l'utilisateur existe
        $stmt = $db->prepare("SELECT u.user_id, u.prenom, u.mdp, u.has_access, r.role_name
                              FROM user u
                              JOIN role r ON u.role_id = r.role_id
                              WHERE u.email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // ⚠️ ici mdp est en clair → à remplacer par password_hash() / password_verify()
            if ($mdp === $user['mdp']) {
                if ($user['role_name'] === "user" && $user['has_access'] == 1) {
                    $_SESSION["prenom"] = $user["prenom"];
                    $_SESSION["role"]   = $user["role_name"];
                    header("Location: webmapping_mingara.php");
                    exit();
                } elseif ($user['role_name'] === "admin") {
                    $_SESSION["prenom"] = $user["prenom"];
                    $_SESSION["role"]   = $user["role_name"];
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    echo "Accès refusé : vous n'avez pas encore l'autorisation.";
                }
            } else {
                echo "Mot de passe incorrect.";
            }
        } else {
            echo "Utilisateur introuvable.";
        }
    }
} catch (PDOException $e) {
    echo "Erreur DB : " . $e->getMessage();
}
?>
