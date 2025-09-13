<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        // Récupérer le prix de vente du produit
        $stmt = $pdo->prepare('SELECT prix_vente FROM produits WHERE id = ?');
        $stmt->execute([$data['product_id']]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $total = $product['prix_vente'] * $data['quantity'];
            echo json_encode([
                'success' => true,
                'total' => $total
            ]);
        } else {
            throw new Exception('Produit non trouvé');
        }
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} 