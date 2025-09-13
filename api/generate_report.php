<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $startDate = $data['startDate'];
    $endDate = $data['endDate'];
    
    try {
        // Récupérer les commandes avec le profit pour la période
        $stmt = $pdo->prepare('
            SELECT 
                o.date,
                o.client_nom,
                o.client_contact,
                o.grand_total,
                COALESCE(SUM(op.quantity * (p.prix_vente - p.prix_achat)), 0) as profit
            FROM ordres o
            LEFT JOIN ordre_prod op ON o.id = op.order_id
            LEFT JOIN produits p ON op.product_id = p.id
            WHERE o.date BETWEEN ? AND ?
            GROUP BY o.id, o.date, o.client_nom, o.client_contact, o.grand_total
            ORDER BY o.date ASC
        ');
        $stmt->execute([$startDate, $endDate]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // S'assurer que le profit est un nombre
        foreach ($orders as &$order) {
            $order['profit'] = floatval($order['profit']);
        }
        
        echo json_encode([
            'orders' => $orders
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la génération du rapport']);
    }
} 