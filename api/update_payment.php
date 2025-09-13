<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        $pdo->beginTransaction();
        
        // Récupérer l'ordre actuel
        $stmt = $pdo->prepare('SELECT * FROM ordres WHERE id = ?');
        $stmt->execute([$data['order_id']]);
        $order = $stmt->fetch();
        
        // Calculer le nouveau montant dû
        $newPaidAmount = $order['montant_paye'] + $data['payment'];
        $newDueAmount = $order['grand_total'] - $newPaidAmount;
        
        // Mettre à jour l'ordre
        $stmt = $pdo->prepare('UPDATE ordres SET montant_paye = ?, montant_du = ? WHERE id = ?');
        $stmt->execute([$newPaidAmount, $newDueAmount, $data['order_id']]);
        
        $pdo->commit();
        echo json_encode(['success' => true]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
} 