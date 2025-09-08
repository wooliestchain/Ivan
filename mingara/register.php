<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $db = new PDO("sqlite:database.db");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $prenom = trim($_POST["prenom"]);
        $email  = trim($_POST["email"]);
        $mdp    = $_POST["mdp"];

        $stmt = $db->prepare("SELECT COUNT(*) FROM user WHERE email = :email");
        $stmt->execute([":email" => $email]);
        if ($stmt->fetchColumn() > 0) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $stmt = $db->prepare("INSERT INTO user (prenom, email, mdp, has_access, role_id)
                                  VALUES (:prenom, :email, :mdp, 0, 2)");
            $stmt->execute([
                ":prenom" => $prenom,
                ":email"  => $email,
                ":mdp"    => $mdp
            ]);
            $success = "Inscription réussie. En attente de validation.";
        }
    } catch (PDOException $e) {
        $error = "Erreur DB : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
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
            background: #764ba2;
            color: white;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-submit:hover {
            background: #6b3e91;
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
        <h2>Inscription</h2>
        <?php if (!empty($error)) : ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if (!empty($success)) : ?>
            <p style="color:green;"><?php echo $success; ?></p>
        <?php endif; ?>
        <form method="post" action="register.php">
            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" required>
            </div>
            <div class="form-group">
                <label>Email :</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mot de passe :</label>
                <input type="password" name="mdp" required>
            </div>
            <button type="submit" class="btn-submit">S'inscrire</button>
        </form>
        <div class="auth-footer">
            Déjà un compte ? <a href="login.php">Connexion</a>
        </div>
    </div>
</div>
</body>
</html>
