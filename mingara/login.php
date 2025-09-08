<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $db = new PDO("sqlite:database.db");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $email = trim($_POST["email"]);
        $mdp   = $_POST["mdp"];

        $stmt = $db->prepare("SELECT u.*, r.role_name FROM user u JOIN role r ON u.role_id = r.role_id WHERE email = :email");
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $mdp === $user["mdp"]) { // ⚠️ à sécuriser avec password_verify()
            if ($user["role_name"] === "user" && $user["has_access"] == 1) {
                $_SESSION["prenom"] = $user["prenom"];
                $_SESSION["role"]   = $user["role_name"];
                header("Location: webmapping_mingara.php");
                exit();
            } elseif ($user["role_name"] === "admin") {
                $_SESSION["prenom"] = $user["prenom"];
                $_SESSION["role"]   = $user["role_name"];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Votre compte n’a pas encore été activé.";
            }
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        $error = "Erreur DB : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
    <style>
        <?php include "style.css"; ?>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .auth-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .auth-card h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #495057;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 1rem;
        }
        .btn-submit {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-submit:hover {
            background: #5a67d8;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        .auth-footer a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h2>Connexion</h2>
        <?php if (!empty($error)) : ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <div class="form-group">
                <label>Email :</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mot de passe :</label>
                <input type="password" name="mdp" required>
            </div>
            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
        <div class="auth-footer">
            Pas de compte ? <a href="register.php">Inscription</a>
        </div>
    </div>
</div>
</body>
</html>
