<?php
require_once 'api/config.php';
require_once 'api/auth.php';

$success_message = '';
$error_message = '';

// Traitement du changement de nom d'utilisateur
if (isset($_POST['change_username'])) {
    $new_username = trim($_POST['username']);

    if (!empty($new_username)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
            $stmt->execute([$new_username, 3]);
            $success_message = "Nom d'utilisateur modifié avec succès";
        } catch (PDOException $e) {
            $error_message = "Erreur lors de la modification du nom d'utilisateur : " . $e->getMessage();
        }
    } else {
        $error_message = "Le champ nom d'utilisateur ne peut pas être vide";
    }
}

// Traitement du changement de mot de passe
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
        // Vérifier le mot de passe actuel
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([3]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password) {
                try {
                    // Hacher le nouveau mot de passe
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, 3]);
                    $success_message = "Mot de passe modifié avec succès";
                } catch (PDOException $e) {
                    $error_message = "Erreur lors de la modification du mot de passe : " . $e->getMessage();
                }
            } else {
                $error_message = "Les nouveaux mots de passe ne correspondent pas";
            }
        } else {
            $error_message = "Mot de passe actuel incorrect";
        }
    } else {
        $error_message = "Tous les champs sont obligatoires";
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Gestion de Stock</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .settings-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .settings-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }

        .settings-section:hover {
            transform: translateY(-5px);
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h2 i {
            color: #3498db;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 500;
            font-size: 0.95rem;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
            background: white;
        }

        button {
            background: #3498db;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        button i {
            font-size: 1.1rem;
        }

        .success-message, .error-message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        .success-message {
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }

        .success-message i, .error-message i {
            font-size: 1.2rem;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Style pour les champs de mot de passe */
        .password-field {
            position: relative;
        }

        .password-field i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            cursor: pointer;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .settings-container {
                padding: 0 15px;
            }

            .settings-section {
                padding: 1.5rem;
            }

            button {
                width: 100%;
                justify-content: center;
            }
        }

        .nav-right {
            margin-left: auto;
            display: flex;
            gap: 10px;
        }
        
        .logout-btn {
            background-color: #dc3545;
        }
        
        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Gestion de Stock</h1>
            <nav>
                <button onclick="window.location.href='dashboard.php'">Dashboard</button>
                <button onclick="window.location.href='index.html#products'">Produits</button>
                <button onclick="window.location.href='index.html#categories'">Catégories</button>
                <button onclick="window.location.href='index.html#brands'">Marques</button>
                <button onclick="window.location.href='ordre.php'">Ordres</button>
                <button onclick="window.location.href='rapport.php'">Rapport</button>
                <div class="nav-right">
                    <button onclick="window.location.href='settings.php'" class="settings-btn active">
                        <i class="fas fa-cog"></i> Paramètres
                    </button>
                    <button onclick="window.location.href='logout.php'" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </div>
            </nav>
        </header>

        <div class="settings-container">
            <?php if ($success_message): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <div class="settings-section">
                <h2><i class="fas fa-user"></i> Change Username</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Enter new username">
                    </div>
                    <button type="submit" name="change_username">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>

            <div class="settings-section">
                <h2><i class="fas fa-lock"></i> Change Password</h2>
                <form method="POST">
                    <div class="form-group password-field">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required placeholder="Enter current password">
                        <i class="fas fa-eye-slash toggle-password"></i>
                    </div>
                    <div class="form-group password-field">
                        <label>New password</label>
                        <input type="password" name="new_password" required placeholder="Enter new password">
                        <i class="fas fa-eye-slash toggle-password"></i>
                    </div>
                    <div class="form-group password-field">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required placeholder="Confirm new password">
                        <i class="fas fa-eye-slash toggle-password"></i>
                    </div>
                    <button type="submit" name="change_password">
                        <i class="fas fa-key"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling;
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.replace('fa-eye-slash', 'fa-eye');
                } else {
                    input.type = 'password';
                    this.classList.replace('fa-eye', 'fa-eye-slash');
                }
            });
        });
    </script>
</body>
</html> 