<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les informations de l'utilisateur connecté
$username = $_SESSION['username'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Gestion de Stock</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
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
                <button onclick="window.location.href='dashboard.php'" class="active">Tableau de Bord</button>
                <button onclick="window.location.href='index.html#products'">Produits</button>
                <button onclick="window.location.href='index.html#categories'">Catégories</button>
                <button onclick="window.location.href='index.html#brands'">Marques</button>
                <button onclick="window.location.href='ordre.php'">Commandes</button>
                <button onclick="window.location.href='rapport.php'">Rapports</button>
                <div class="nav-right">
                    <button onclick="window.location.href='settings.php'" class="settings-btn">
                        <i class="fas fa-cog"></i> Paramètres
                    </button>
                    <button onclick="window.location.href='logout.php'" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </div>
            </nav>
        </header>

        <main>
            <div class="stats-container">
                <a href="index.html#products" class="stat-card green">
                    <h3>Total Produits</h3>
                    <div class="stat-number" id="totalProducts">0</div>
                </a>

                <a href="liste_commande.php" class="stat-card blue">
                    <h3>Total Commandes</h3>
                    <div class="stat-number" id="totalOrders">0</div>
                </a>

                <a href="credit.php" class="stat-card red">
                    <h3>Crédit</h3>
                    <div class="stat-number" id="credit">0</div>
                </a>
                <a href="alert_stock.php" class="stat-card green">
                    <h3>Alerte Stock</h3>
                    <div class="stat-number" id="lowStock">0</div>
                </a>
            </div>

            <div class="revenue-calendar-container">
                <div class="revenue-card">
                    <div class="revenue-item">
                        <h3>Chiffre d'Affaires Total</h3>
                        <div class="amount" id="revenue">0 DA</div>
                        <div class="icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="revenue-item">
                        <h3>Profit Total</h3>
                        <div class="amount" id="profit">0 DA</div>
                        <div class="icon">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>

                <div class="calendar-card">
                    <div class="calendar-header">
                        <h3>Calendrier</h3>
                    </div>
                    <div class="calendar" id="calendar">
                        <div class="calendar-nav">
                            <button class="prev-month">&lt;</button>
                            <h4 class="current-month">Février 2025</h4>
                            <button class="next-month">&gt;</button>
                            <button class="today">Aujourd'hui</button>
                        </div>
                        <div class="calendar-grid">
                            <!-- Le calendrier sera généré en JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="dashboard.js"></script>
</body>
</html>  
