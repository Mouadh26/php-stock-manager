<?php
require_once 'config.php';
require_once 'auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare('
            SELECT p.*, c.nom as categorie_nom, b.nom as brand_nom 
            FROM produits p
            LEFT JOIN categories c ON p.categorie_id = c.id
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.id = ?
        ');
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Produit non trouvé']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'ID non fourni']);
} 