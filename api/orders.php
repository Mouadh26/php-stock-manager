<?php
require_once 'config.php';

header('Content-Type: application/json');

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Récupérer tous les ordres avec les informations du produit
        $stmt = $pdo->query('SELECT o.*, p.nom as produit_nom 
                            FROM ordres o 
                            LEFT JOIN produits p ON o.produit_id = p.id 
                            ORDER BY o.date DESC');
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        try {
            // Commencer une transaction
            $pdo->beginTransaction();
            
            // Vérifier le stock disponible
            $stmt = $pdo->prepare('SELECT quantite FROM produits WHERE id = ?');
            $stmt->execute([$data['produit_id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product['quantite'] < $data['quantite']) {
                throw new Exception('Stock insuffisant');
            }
            
            // Créer l'ordre
            $stmt = $pdo->prepare('INSERT INTO ordres (
                date, client_nom, client_contact, 
                produit_id, quantite, prix_unitaire, total, 
                montant_paye, montant_du
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                
            $stmt->execute([
                $data['date'],
                $data['client_nom'],
                $data['client_contact'],
                $data['produit_id'],
                $data['quantite'],
                $data['prix_unitaire'],
                $data['total'],
                $data['montant_paye'],
                $data['montant_du']
            ]);
            
            // Mettre à jour le stock
            $stmt = $pdo->prepare('UPDATE produits SET quantite = quantite - ? WHERE id = ?');
            $stmt->execute([$data['quantite'], $data['produit_id']]);
            
            // Valider la transaction
            $pdo->commit();
            
            echo json_encode(['success' => true]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
} 