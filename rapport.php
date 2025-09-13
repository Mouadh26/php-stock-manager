<?php
require_once 'api/config.php';
require_once 'api/auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Ventes</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .report-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 2rem auto;
        }

        .report-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: bold;
            color: #333;
        }

        .form-group input[type="date"] {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .generate-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }

        .generate-btn:hover {
            background: #45a049;
        }

        .report-results {
            margin-top: 2rem;
            display: none;
        }

        .report-results.visible {
            display: block;
        }

        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .summary-card {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .summary-card h3 {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }

        .summary-card .value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2196F3;
            margin: 0.5rem 0;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .report-table th,
        .report-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .report-table th {
            background: #f4f4f4;
            font-weight: bold;
        }

        .report-table tr:hover {
            background: #f8f9fa;
        }

        .print-button-container {
            text-align: right;
            margin-bottom: 1rem;
        }

        .print-btn {
            background: #2196F3;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .print-btn:hover {
            background: #1976D2;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
                font-size: 12pt;
            }

            .no-print, .report-form, .print-btn {
                display: none;
            }

            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }

            .report-date {
                text-align: left;
                margin-bottom: 10px;
            }

            .report-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .report-table th,
            .report-table td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }

            .report-table tfoot td {
                border-top: 2px solid black;
            }
        }

        .print-only {
            display: none;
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
        <header class="no-print">
            <h1>Gestion de Stock</h1>
            <nav>
                <button onclick="window.location.href='dashboard.php'">Dashboard</button>
                <button onclick="window.location.href='index.html#products'">Produits</button>
                <button onclick="window.location.href='index.html#categories'">Catégories</button>
                <button onclick="window.location.href='index.html#brands'">Marques</button>
                <button onclick="window.location.href='ordre.php'">Ordres</button>
                <button onclick="window.location.href='rapport.php'" class="active">Rapport</button>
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
            <div class="report-container">
                <h2>Rapport des Ventes</h2>
                <form id="reportForm" class="report-form no-print">
                    <div class="form-group">
                        <label>Date Début</label>
                        <input type="date" id="startDate" required>
                    </div>
                    <div class="form-group">
                        <label>Date Fin</label>
                        <input type="date" id="endDate" required>
                    </div>
                    <button type="submit" class="generate-btn">
                        <i class="fas fa-file-alt"></i>
                        Générer Rapport
                    </button>
                </form>

                <div id="reportResults" class="report-results">
                    <!-- En-tête du rapport -->
                    <div class="report-header">
                        <h2>Order Report Slip</h2>
                        <div class="report-date">
                            <?php echo date('d/m/Y H:i'); ?>
                        </div>
                    </div>

                    <!-- Bouton d'impression -->
                    <div class="print-button-container no-print">
                        <button onclick="window.print()" class="print-btn">
                            <i class="fas fa-print"></i>
                            Imprimer Rapport
                        </button>
                    </div>

                    <!-- Tableau des commandes -->
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Order Date</th>
                                <th>Client Name</th>
                                <th>Contact</th>
                                <th>Grand Total</th>
                                <th>Profit</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody">
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right;"><strong>Total Amount</strong></td>
                                <td id="totalAmount">0.00</td>
                                <td id="totalProfit">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('reportForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            try {
                const response = await fetch('api/generate_report.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ startDate, endDate })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    const tableBody = document.getElementById('reportTableBody');
                    tableBody.innerHTML = '';
                    
                    let totalAmount = 0;
                    let totalProfit = 0;
                    
                    data.orders.forEach(order => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${new Date(order.date).toLocaleDateString()}</td>
                            <td>${order.client_nom}</td>
                            <td>${order.client_contact}</td>
                            <td>${parseFloat(order.grand_total).toFixed(2)}</td>
                            <td>${parseFloat(order.profit).toFixed(2)}</td>
                        `;
                        tableBody.appendChild(row);
                        totalAmount += parseFloat(order.grand_total);
                        totalProfit += parseFloat(order.profit);
                    });
                    
                    // Mettre à jour les totaux
                    document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
                    document.getElementById('totalProfit').textContent = totalProfit.toFixed(2);
                    
                    document.getElementById('reportResults').classList.add('visible');
                    
                } else {
                    alert('Erreur lors de la génération du rapport');
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la génération du rapport');
            }
        });
    </script>
</body>
</html> 