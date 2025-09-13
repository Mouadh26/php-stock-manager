<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        try {
            if(isset($_GET['id'])) {
                $stmt = $pdo->prepare('SELECT * FROM brands WHERE id = ?');
                $stmt->execute([$_GET['id']]);
                $brand = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$brand) {
                    throw new Exception('Marque non trouvée');
                }
                echo json_encode($brand);
            } else {
                $stmt = $pdo->query('SELECT * FROM brands ORDER BY nom');
                $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($brands);
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'POST':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['nom'])) {
                throw new Exception('Le nom de la marque est requis');
            }

            // Vérifier si la marque existe déjà
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM brands WHERE nom = ?');
            $stmt->execute([$data['nom']]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception('Cette marque existe déjà');
            }

            $stmt = $pdo->prepare('INSERT INTO brands (nom) VALUES (?)');
            $stmt->execute([$data['nom']]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'PUT':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id']) || empty($data['nom'])) {
                throw new Exception('ID et nom sont requis');
            }

            // Vérifier si la marque existe
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM brands WHERE id = ?');
            $stmt->execute([$data['id']]);
            if ($stmt->fetchColumn() == 0) {
                throw new Exception('Marque non trouvée');
            }

            $stmt = $pdo->prepare('UPDATE brands SET nom = ? WHERE id = ?');
            $stmt->execute([$data['nom'], $data['id']]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'DELETE':
        try {
            $id = $_GET['id'];
            
            // Vérifier si la marque est utilisée par des produits
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM produits WHERE brand_id = ?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception('Cette marque est utilisée par des produits et ne peut pas être supprimée');
            }

            $stmt = $pdo->prepare('DELETE FROM brands WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
} 