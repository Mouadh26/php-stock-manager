<?php
require_once 'api/config.php';
require_once 'api/auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crédits Clients</title>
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
                <h2>Liste des Crédits Clients</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Contact</th>
                            <th>Total Commande</th>
                            <th>Montant Payé</th>
                            <th>Reste à Payer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query('
                            SELECT * FROM ordres 
                            WHERE montant_du > 0 
                            ORDER BY date DESC
                        ');
                        while($credit = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$credit['date']}</td>
                                <td>{$credit['client_nom']}</td>
                                <td>{$credit['client_contact']}</td>
                                <td>{$credit['grand_total']} DA</td>
                                <td>{$credit['montant_paye']} DA</td>
                                <td class='credit-amount'>{$credit['montant_du']} DA</td>
                                <td>
                                    <button onclick=\"updatePayment({$credit['id']})\" class='btn-edit'>
                                        Mettre à jour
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
    function updatePayment(orderId) {
        const newPayment = prompt("Entrez le montant du paiement:");
        if (newPayment !== null && !isNaN(newPayment)) {
            // Envoyer la mise à jour au serveur
            fetch('api/update_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: orderId,
                    payment: newPayment
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Paiement mis à jour avec succès');
                    window.location.reload();
                } else {
                    alert('Erreur lors de la mise à jour');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la mise à jour');
            });
        }
    }
    </script>
</body>
</html> 