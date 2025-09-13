<?php
require_once 'api/config.php';
require_once 'api/auth.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        $pdo->beginTransaction();
        
        // Créer l'ordre principal
        $stmt = $pdo->prepare('INSERT INTO ordres (
            date,
            client_nom,
            client_contact,
            remise,
            grand_total,
            montant_paye,
            montant_du
        ) VALUES (?, ?, ?, ?, ?, ?, ?)');
            
        $stmt->execute([
            $data['date'],
            $data['client_nom'],
            $data['client_contact'],
            $data['remise'],
            $data['grand_total'],
            $data['montant_paye'],
            $data['montant_du']
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        // Insérer les produits de l'ordre et mettre à jour les stocks
        foreach ($data['produits'] as $produit) {
            // Vérifier le stock disponible
            $stmt = $pdo->prepare('SELECT quantite FROM produits WHERE id = ?');
            $stmt->execute([$produit['product_id']]);
            $stockDispo = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stockDispo['quantite'] < $produit['quantity']) {
                throw new Exception('Stock insuffisant pour le produit ID: ' . $produit['product_id']);
            }
            
            // Insérer dans ordre_prod
            $stmt = $pdo->prepare('INSERT INTO ordre_prod (
                order_id,
                product_id,
                quantity,
                rate,
                total
            ) VALUES (?, ?, ?, ?, ?)');
            
            $stmt->execute([
                $orderId,
                $produit['product_id'],
                $produit['quantity'],
                $produit['rate'],
                $produit['total']
            ]);
            
            // Mettre à jour le stock du produit
            $stmt = $pdo->prepare('UPDATE produits 
                                 SET quantite = quantite - ? 
                                 WHERE id = ?');
            $stmt->execute([
                $produit['quantity'],
                $produit['product_id']
            ]);
        }
        
        $pdo->commit();
        echo json_encode(['success' => true]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Récupérer la liste des produits disponibles avec leurs détails
$stmt = $pdo->query('
    SELECT p.*, c.nom as categorie_nom, b.nom as brand_nom 
    FROM produits p
    LEFT JOIN categories c ON p.categorie_id = c.id
    LEFT JOIN brands b ON p.brand_id = b.id
    WHERE p.quantite > 0
    ORDER BY p.nom ASC
');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Ordres</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .order-form {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .order-header {
            background: #f4f4f4;
            padding: 10px;
            margin-bottom: 20px;
        }
        .order-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .order-grid .header {
            font-weight: bold;
            background: #f4f4f4;
            padding: 10px;
        }
        .order-line {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }
        .order-line input, .order-line select {
            width: 100%;
            padding: 8px;
        }
        .order-summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .form-row label {
            width: 150px;
            margin-right: 10px;
        }
        .form-row input, .form-row select {
            flex: 1;
            padding: 8px;
        }
        .button-group {
            margin-top: 20px;
            text-align: center;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .delete-line {
            cursor: pointer;
            color: red;
            padding: 5px;
        }

        /* Styles responsifs pour mobile */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .order-form {
                padding: 10px;
            }

            .order-grid {
                display: none; /* Cacher les en-têtes sur mobile */
            }

            .order-line {
                grid-template-columns: 1fr;
                gap: 5px;
                padding: 10px;
                background: #f9f9f9;
                border-radius: 5px;
                position: relative;
            }

            .order-line select,
            .order-line input {
                margin-bottom: 5px;
            }

            .order-line::before {
                content: 'Produit:';
                font-weight: bold;
            }

            .order-line .rate::before {
                content: 'Prix:';
                font-weight: bold;
                display: block;
            }

            .order-line .quantity::before {
                content: 'Quantité:';
                font-weight: bold;
                display: block;
            }

            .order-line .total::before {
                content: 'Total:';
                font-weight: bold;
                display: block;
            }

            .delete-line {
                position: absolute;
                top: 5px;
                right: 5px;
            }

            .order-summary {
                grid-template-columns: 1fr;
            }

            .form-row {
                flex-direction: column;
                align-items: stretch;
            }

            .form-row label {
                width: 100%;
                margin-bottom: 5px;
            }

            .form-row input,
            .form-row select {
                width: 100%;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group button {
                width: 100%;
                margin-bottom: 5px;
            }

            /* Ajuster la taille des polices pour mobile */
            body {
                font-size: 14px;
            }

            input, select, button {
                font-size: 16px; /* Évite le zoom automatique sur iOS */
            }

            h1 {
                font-size: 1.5rem;
            }

            h2 {
                font-size: 1.2rem;
            }
        }

        /* Styles pour très petits écrans */
        @media (max-width: 480px) {
            .container {
                padding: 5px;
            }

            .order-form {
                padding: 5px;
            }

            .form-row input,
            .form-row select {
                padding: 6px;
            }

            .button-group button {
                padding: 8px;
            }
        }

        /* Styles pour le menu déroulant */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 4px;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
            border-radius: 4px;
        }

        .show {
            display: block;
        }

        /* Ajustements pour mobile */
        @media (max-width: 768px) {
            .dropdown-content {
                position: static;
                width: 100%;
                box-shadow: none;
                margin-top: 5px;
            }

            .dropdown {
                display: block;
                width: 100%;
            }

            .dropbtn {
                width: 100%;
                margin-bottom: 5px;
            }
        }

        /* Styles pour le header responsive */
        header {
            background: #333;
            color: #fff;
            padding: 1rem;
            margin-bottom: 2rem;
        }

        header h1 {
            margin: 0;
            text-align: center;
            font-size: 1.8rem;
        }

        nav {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        nav button {
            background: transparent;
            color: white;
            border: 1px solid #555;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            min-width: 100px;
        }

        nav button:hover {
            background: #444;
        }

        nav button.active {
            background: #4CAF50;
            border-color: #4CAF50;
        }

        /* Styles responsifs pour mobile */
        @media (max-width: 768px) {
            header {
                padding: 0.8rem;
                margin-bottom: 1rem;
            }

            header h1 {
                font-size: 1.4rem;
            }

            nav {
                flex-direction: column;
                gap: 5px;
            }

            nav button {
                width: 100%;
                padding: 12px;
                margin: 2px 0;
                font-size: 16px;
            }
        }

        /* Styles pour très petits écrans */
        @media (max-width: 480px) {
            header {
                padding: 0.5rem;
            }

            header h1 {
                font-size: 1.2rem;
            }

            nav button {
                padding: 10px;
                font-size: 14px;
            }
        }

        .product-select {
            width: 100%;
            padding: 8px;
            font-size: 14px;
        }

        .product-select option {
            padding: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Pour styliser le select sur les navigateurs modernes */
        .product-select {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .product-select:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
        }

        /* Style pour les options au survol */
        .product-select option:hover {
            background-color: #f5f5f5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-select {
                font-size: 12px;
            }
            
            .product-select option {
                padding: 6px;
                font-size: 12px;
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
                <button onclick="window.location.href='dashboard.php'">Tableau de bord</button>
                <button onclick="window.location.href='index.html#products'">Produits</button>
                <button onclick="window.location.href='index.html#categories'">Catégories</button>
                <button onclick="window.location.href='index.html#brands'">Marques</button>
                <button onclick="window.location.href='ordre.php'" class="active">commandes</button>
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
            <div class="order-form">
                <div class="order-header">
                    <h2>Ajouter Ordre</h2>
                </div>

                <form id="orderForm">
                    <div class="form-row">
                        <label>Date Commande</label>
                        <input type="date" id="orderDate" required>
                    </div>
                    <div class="form-row">
                        <label>Nom Client</label>
                        <input type="text" id="clientName" placeholder="Client Name" required>
                    </div>
                    <div class="form-row">
                        <label>Client Contact</label>
                        <input type="text" id="clientContact" placeholder="Contact Number" required>
                    </div>

                    <div class="order-grid">
                        <div class="header">Produit</div>
                        <div class="header">Prix Unitaire</div>
                        <div class="header">Quantitie</div>
                        <div class="header">Total</div>
                    </div>

                    <div id="orderLines">
                        <div class="order-line">
                            <select class="product-select" onchange="updateRate(this)">
                                <option value="">~~SELECT~~</option>
                                <?php foreach($products as $product): ?>
                                    <option value="<?= $product['id'] ?>" 
                                            data-price="<?= $product['prix_vente'] ?>"
                                            data-stock="<?= $product['quantite'] ?>">
                                        <?= $product['nom'] ?> | 
                                        <?= $product['categorie_nom'] ?> | 
                                        <?= $product['brand_nom'] ?> | 
                                        <?= $product['size'] ?? '' ?> | 
                                        <?= $product['couleur'] ?? '' ?> | 
                                        Stock: <?= $product['quantite'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" class="rate" readonly>
                            <input type="number" class="quantity" onchange="calculateLineTotal(this)" min="1">
                            <input type="number" class="total" readonly>
                            <span class="delete-line" onclick="deleteLine(this)">🗑️</span>
                        </div>
                    </div>

                    <div class="order-summary">
                        <div>
                            
                            <div class="form-row">
                                <label>Prix Totale</label>
                                <input type="number" id="totalPrice" readonly value="0.00">
                            </div>
                            <div class="form-row">
                                <label>Réduction</label>
                                <input type="number" id="discount" value="0" onchange="calculateGrandTotal()">
                            </div>
                            <div class="form-row">
                                <label>Grand Total</label>
                                <input type="number" id="grandTotal" readonly value="0.00">
                            </div>
                        </div>
                        <div>
                            <div class="form-row">
                                <label>Montant Payé</label>
                                <input type="number" id="paidAmount" onchange="calculateDueAmount()">
                            </div>
                            <div class="form-row">
                                <label>Montant Restant</label>
                                <input type="number" id="dueAmount" readonly value="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" onclick="addOrderLine()" class="btn-edit">Ajouter Produit</button>
                        <button type="submit" class="btn-edit">Enregistrer</button>
                        <button type="reset" class="btn-delete">Réinitialiser</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Initialiser la date à aujourd'hui
        document.getElementById('orderDate').valueAsDate = new Date();

        function updateRate(select) {
            const line = select.closest('.order-line');
            const option = select.options[select.selectedIndex];
            const rate = option.dataset.price || 0;
            
            // Définir le taux
            line.querySelector('.rate').value = rate;
            
            // Initialiser la quantité à 1 par défaut
            const quantityInput = line.querySelector('.quantity');
            if (!quantityInput.value) {
                quantityInput.value = 1;
            }
            
            // Calculer le total de la ligne
            calculateLineTotal(quantityInput);
        }

        function calculateLineTotal(input) {
            const line = input.closest('.order-line');
            const rate = parseFloat(line.querySelector('.rate').value) || 0;
            const quantity = parseFloat(input.value) || 0;
            const total = rate * quantity;
            line.querySelector('.total').value = total.toFixed(2);
            calculateSubTotal();
        }

        function calculateSubTotal() {
            const totals = [...document.querySelectorAll('.total')].map(input => parseFloat(input.value) || 0);
            const subTotal = totals.reduce((sum, val) => sum + val, 0);
            //document.getElementById('subAmount').value = subTotal.toFixed(2);
            document.getElementById('totalPrice').value = subTotal.toFixed(2);
            
            // Initialiser le montant payé avec le sous-total
            const paidAmountInput = document.getElementById('paidAmount');
            if (!paidAmountInput.value) {
                paidAmountInput.value = subTotal.toFixed(2);
            }
            
            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            const totalPrice = parseFloat(document.getElementById('totalPrice').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const grandTotal = totalPrice - discount;
            document.getElementById('grandTotal').value = grandTotal.toFixed(2);
            
            // Initialiser ou mettre à jour le montant payé
            const paidAmountInput = document.getElementById('paidAmount');
            
            // Si le champ est vide ou égal au total précédent, mettre le nouveau total
            if (!paidAmountInput.value || parseFloat(paidAmountInput.value) === totalPrice) {
                paidAmountInput.value = grandTotal.toFixed(2);
            } else {
                // Sinon, ajuster le montant payé en fonction de la remise
                const newPaidAmount = Math.max(0, parseFloat(paidAmountInput.value) - discount);
                paidAmountInput.value = newPaidAmount.toFixed(2);
            }
            
            calculateDueAmount();
        }

        function calculateDueAmount() {
            const grandTotal = parseFloat(document.getElementById('grandTotal').value) || 0;
            const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
            const dueAmount = Math.max(0, grandTotal - paidAmount);
            document.getElementById('dueAmount').value = dueAmount.toFixed(2);
        }

        function addOrderLine() {
            const template = document.querySelector('.order-line').cloneNode(true);
            template.querySelectorAll('input').forEach(input => input.value = '');
            template.querySelector('select').selectedIndex = 0;
            
            // Ajouter la nouvelle ligne
            document.getElementById('orderLines').appendChild(template);
            
            // Réinitialiser les calculs
            calculateSubTotal();
        }

        function deleteLine(button) {
            const lines = document.querySelectorAll('.order-line');
            if (lines.length > 1) {
                button.closest('.order-line').remove();
                calculateSubTotal();
            }
        }

        document.getElementById('orderForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Récupérer tous les produits du formulaire
            const produits = [];
            document.querySelectorAll('.order-line').forEach(line => {
                if (line.querySelector('.product-select').value) {
                    produits.push({
                        product_id: line.querySelector('.product-select').value,
                        quantity: line.querySelector('.quantity').value,
                        rate: line.querySelector('.rate').value,
                        total: line.querySelector('.total').value
                    });
                }
            });
            
            const formData = {
                date: document.getElementById('orderDate').value,
                client_nom: document.getElementById('clientName').value,
                client_contact: document.getElementById('clientContact').value,
                remise: document.getElementById('discount').value,
                grand_total: document.getElementById('grandTotal').value,
                montant_paye: document.getElementById('paidAmount').value,
                montant_du: document.getElementById('dueAmount').value,
                produits: produits
            };

            try {
                const response = await fetch('ordre.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    alert('Ordre créé avec succès!');
                    window.location.reload();
                } else {
                    const data = await response.json();
                    alert(data.error || 'Erreur lors de la création de l\'ordre');
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la création de l\'ordre');
            }
        });

        // Ajouter au début du script existant
        function toggleDropdown() {
            document.getElementById("ordreDropdown").classList.toggle("show");
        }

        // Fermer le menu déroulant si l'utilisateur clique en dehors
        window.onclick = function(event) {
            if (!event.target.matches('.dropbtn')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        function formatProductOption(product) {
            return `${product.nom} | ${product.categorie_nom} | ${product.brand_nom} | ` +
                   `${product.size || ''} | ${product.couleur || ''} | Stock: ${product.quantite}`;
        }

        // Pour filtrer les produits pendant la saisie
        document.querySelectorAll('.product-select').forEach(select => {
            select.addEventListener('keyup', function(e) {
                const searchText = e.target.value.toLowerCase();
                Array.from(select.options).forEach(option => {
                    const text = option.text.toLowerCase();
                    option.style.display = text.includes(searchText) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html> 