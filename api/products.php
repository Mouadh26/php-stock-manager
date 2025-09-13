<?php
require_once 'config.php';

header('Content-Type: application/json');

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        try {
            if(isset($_GET['id'])) {
                $stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
                $stmt->execute([$_GET['id']]);
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            } else {
                $stmt = $pdo->query('SELECT p.*, c.nom as categorie_nom, b.nom as brand_nom 
                    FROM produits p 
                    LEFT JOIN categories c ON p.categorie_id = c.id 
                    LEFT JOIN brands b ON p.brand_id = b.id
                    ORDER BY p.id DESC');
                
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($products === false) {
                    throw new Exception("Erreur lors de la récupération des produits");
                }
                
                echo json_encode($products);
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare('INSERT INTO produits (nom, categorie_id, brand_id, size, couleur, prix_achat, prix_vente, quantite) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['nom'],
            $data['categorie_id'],
            $data['brand_id'],
            $data['size'],
            $data['couleur'],
            $data['prix_achat'],
            $data['prix_vente'],
            $data['quantite']
        ]);
        echo json_encode(['success' => true]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare('UPDATE produits SET 
                              nom = ?, categorie_id = ?, brand_id = ?, 
                              size = ?, couleur = ?, prix_achat = ?, 
                              prix_vente = ?, quantite = ? 
                              WHERE id = ?');
        $stmt->execute([
            $data['nom'],
            $data['categorie_id'],
            $data['brand_id'],
            $data['size'],
            $data['couleur'],
            $data['prix_achat'],
            $data['prix_vente'],
            $data['quantite'],
            $data['id']
        ]);
        echo json_encode(['success' => true]);
        break;

    case 'DELETE':
        try {
            $id = $_GET['id'];
            
            // Vérifier si le produit est utilisé dans des ordres
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM ordre_prod WHERE product_id = ?');
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception('Ce produit est lié à des commandes existantes et ne peut pas être supprimé.');
            }
            
            // Si le produit n'est pas utilisé, on peut le supprimer
            $stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'error' => $e->getMessage()
            ]);
        }
        break;
} 