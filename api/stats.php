<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    // Compter le nombre total de produits avec quantité > 0
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM produits WHERE quantite > 0');
    $totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Compter le nombre total de commandes
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM ordres');
    $totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Compter le nombre de produits avec quantité = 0
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM produits WHERE quantite = 0');
    $outOfStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Calculer le total des crédits (montant dû)
    $stmt = $pdo->query('SELECT COALESCE(SUM(montant_du), 0) as total_credit FROM ordres WHERE montant_du > 0');
    $totalCredit = number_format($stmt->fetch(PDO::FETCH_ASSOC)['total_credit'], 2, '.', '');

    // Calculer le chiffre d'affaires total (somme des grand_total des ordres)
    $stmt = $pdo->query('SELECT COALESCE(SUM(grand_total), 0)-SUM(montant_du) AS total_revenue FROM ordres;');
    $totalRevenue = number_format($stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'], 2, '.', '');

    // Calculer le profit total
    // Supposons que nous avons un champ prix_achat dans la table produits
    $stmt = $pdo->query('
          SELECT COALESCE(
                          SUM(op.quantity * (p.prix_vente - p.prix_achat)) - o.montant_du - o.remise, 
                                                                                                       0
                         ) AS total_profit
                          FROM ordre_prod op
                         JOIN produits p ON op.product_id = p.id
                         JOIN ordres o ON op.order_id = o.id;

    ');
    $totalProfit = number_format($stmt->fetch(PDO::FETCH_ASSOC)['total_profit'], 2, '.', '');

    echo json_encode([
        'totalProducts' => $totalProducts,
        'totalOrders' => $totalOrders,
        'outOfStock' => $outOfStock,
        'totalCredit' => $totalCredit,
        'totalRevenue' => $totalRevenue,
        'totalProfit' => $totalProfit
    ]);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la récupération des statistiques']);
} 