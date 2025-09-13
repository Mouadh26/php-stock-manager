<?php
require_once 'api/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Commandes</title>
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
                <h2>Liste des Commandes</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Contact</th>
                            <th>Total</th>
                            <th>Payé</th>
                            <th>Dû</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query('SELECT * FROM ordres ORDER BY date DESC');
                        while($order = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$order['date']}</td>
                                <td>{$order['client_nom']}</td>
                                <td>{$order['client_contact']}</td>
                                <td>{$order['grand_total']}</td>
                                <td>{$order['montant_paye']}</td>
                                <td>{$order['montant_du']}</td>
                                <td>
                                    <button onclick='deleteOrder({$order['id']})' class='btn-delete'>
                                        <i class='fas fa-trash'></i> Supprimer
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

    <script>
    function deleteOrder(orderId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')) {
            fetch('api/delete_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ orderId: orderId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Commande supprimée avec succès');
                    window.location.reload();
                } else {
                    alert(data.error || 'Erreur lors de la suppression');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression');
            });
        }
    }
    </script>
</body>
</html> 