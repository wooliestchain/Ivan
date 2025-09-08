<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

try {
    $db = new PDO("sqlite:database.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET["grant_access"])) {
        $db->prepare("UPDATE user SET has_access = 1 WHERE user_id = :id")
           ->execute([":id" => intval($_GET["grant_access"])]);
        header("Location: admin_dashboard.php"); exit();
    }
    if (isset($_GET["revoke_access"])) {
        $db->prepare("UPDATE user SET has_access = 0 WHERE user_id = :id")
           ->execute([":id" => intval($_GET["revoke_access"])]);
        header("Location: admin_dashboard.php"); exit();
    }
    if (isset($_GET["make_admin"])) {
        $db->prepare("UPDATE user SET role_id = 1 WHERE user_id = :id")
           ->execute([":id" => intval($_GET["make_admin"])]);
        header("Location: admin_dashboard.php"); exit();
    }
    if (isset($_GET["make_user"])) {
        $db->prepare("UPDATE user SET role_id = 2 WHERE user_id = :id")
           ->execute([":id" => intval($_GET["make_user"])]);
        header("Location: admin_dashboard.php"); exit();
    }

    $stmt = $db->query("SELECT u.user_id, u.prenom, u.email, u.has_access, r.role_name
                        FROM user u
                        JOIN role r ON u.role_id = r.role_id
                        ORDER BY u.user_id ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur DB : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord Admin</title>
    <style>
        <?php include "style.css"; ?>

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem;
        }

        .dashboard-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 0.75rem;
            border-bottom: 1px solid #dee2e6;
            text-align: left;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        tr:hover {
            background: #f1f3f5;
        }

        .btn {
            padding: 0.4rem 0.75rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            margin: 2px;
        }

        .btn-access {
            background: #28a745;
            color: white;
        }
        .btn-access:hover { background: #218838; }

        .btn-revoke {
            background: #dc3545;
            color: white;
        }
        .btn-revoke:hover { background: #c82333; }

        .btn-admin {
            background: #007bff;
            color: white;
        }
        .btn-admin:hover { background: #0056b3; }

        .btn-user {
            background: #6c757d;
            color: white;
        }
        .btn-user:hover { background: #5a6268; }

        .logout {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            background: #764ba2;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        .logout:hover { background: #6b3e91; }
    </style>
</head>
<body>
    <div class="dashboard-card">
        <h2>Tableau de bord Admin - <?php echo htmlspecialchars($_SESSION["prenom"]); ?></h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Accès</th>
                <th>Actions</th>
            </tr>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?php echo $u["user_id"]; ?></td>
                <td><?php echo htmlspecialchars($u["prenom"]); ?></td>
                <td><?php echo htmlspecialchars($u["email"]); ?></td>
                <td><?php echo $u["role_name"]; ?></td>
                <td><?php echo $u["has_access"] ? "✅" : "❌"; ?></td>
                <td>
                    <?php if ($u["has_access"] == 0): ?>
                        <a class="btn btn-access" href="?grant_access=<?php echo $u['user_id']; ?>">Donner accès</a>
                    <?php else: ?>
                        <a class="btn btn-revoke" href="?revoke_access=<?php echo $u['user_id']; ?>">Retirer accès</a>
                    <?php endif; ?>

                    <?php if ($u["role_name"] === "user"): ?>
                        <a class="btn btn-admin" href="?make_admin=<?php echo $u['user_id']; ?>">Rendre admin</a>
                    <?php else: ?>
                        <a class="btn btn-user" href="?make_user=<?php echo $u['user_id']; ?>">Rendre user</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <a class="logout" href="logout.php">Se déconnecter</a>
    </div>
</body>
</html>
