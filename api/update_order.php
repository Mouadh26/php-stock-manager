<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        $stmt = $pdo->prepare('UPDATE ordres SET 
            date = ?,
            client_nom = ?,
            client_contact = ?,
            montant_paye = ?,
            montant_du = ?
            WHERE id = ?');
            
        $stmt->execute([
            $data['date'],
            $data['client_nom'],
            $data['client_contact'],
            $data['montant_paye'],
            $data['montant_du'],
            $data['id']
        ]);
        
        echo json_encode(['success' => true]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Méthode non autorisée'
    ]);
} 