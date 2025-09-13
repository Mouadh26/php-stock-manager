<?php
require_once 'api/config.php';
require_once 'api/auth.php';

// Compter le nombre total de produits en alerte stock
$stmt = $pdo->query('SELECT COUNT(*) as total FROM produits WHERE quantite = 0');
$totalStockAlert = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alerte Stock</title>
    <link rel="stylesheet" href="style.css">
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
                <button onclick="window.location.href='dashboard.php'">Dashboard</button>
                <button onclick="window.location.href='index.html#products'">Produits</button>
                <button onclick="window.location.href='index.html#categories'">Catégories</button>
                <button onclick="window.location.href='index.html#brands'">Marques</button>
                <button onclick="window.location.href='ordre.php'">Ordres</button>
                <button onclick="window.location.href='rapport.php'">Rapport</button>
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
            <section class="section">
                <h2>Produits en Stock Épuisé (<?php echo $totalStockAlert; ?> produits)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Marque</th>
                            <th>Stock Actuel</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query('
                            SELECT p.*, c.nom as categorie_nom, b.nom as brand_nom 
                            FROM produits p 
                            LEFT JOIN categories c ON p.categorie_id = c.id 
                            LEFT JOIN brands b ON p.brand_id = b.id 
                            WHERE p.quantite = 0
                            ORDER BY p.nom ASC
                        ');
                        while($product = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$product['nom']}</td>
                                <td>{$product['categorie_nom']}</td>
                                <td>{$product['brand_nom']}</td>
                                <td class='stock-alert'>{$product['quantite']}</td>
                                <td>
                                    <button onclick=\"window.location.href='edit-product.html?id={$product['id']}'\" class='btn-edit'>
                                        Modifier Stock
                                    </button>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html> 