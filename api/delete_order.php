<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $orderId = $data['orderId'];

    try {
        $pdo->beginTransaction();

        // 1. Récupérer les détails de la commande et ses produits
        $stmt = $pdo->prepare('SELECT * FROM ordre_prod WHERE order_id = ?');
        $stmt->execute([$orderId]);
        $orderProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Mettre à jour les stocks des produits
        foreach ($orderProducts as $product) {
            $stmt = $pdo->prepare('UPDATE produits 
                                 SET quantite = quantite + ? 
                                 WHERE id = ?');
            $stmt->execute([
                $product['quantity'],
                $product['product_id']
            ]);
        }

        // 3. Supprimer les entrées dans ordre_prod
        $stmt = $pdo->prepare('DELETE FROM ordre_prod WHERE order_id = ?');
        $stmt->execute([$orderId]);

        // 4. Supprimer la commande
        $stmt = $pdo->prepare('DELETE FROM ordres WHERE id = ?');
        $stmt->execute([$orderId]);

        $pdo->commit();
        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Erreur lors de la suppression de la commande: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Méthode non autorisée'
    ]);
} 