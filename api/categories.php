<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        try {
            if(isset($_GET['id'])) {
                $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
                $stmt->execute([$_GET['id']]);
                $category = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$category) {
                    throw new Exception('Catégorie non trouvée');
                }
                echo json_encode($category);
            } else {
                $stmt = $pdo->query('SELECT * FROM categories ORDER BY nom');
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($categories);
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
                throw new Exception('Le nom de la catégorie est requis');
            }

            // Vérifier si la catégorie existe déjà
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE nom = ?');
            $stmt->execute([$data['nom']]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception('Cette catégorie existe déjà');
            }

            $stmt = $pdo->prepare('INSERT INTO categories (nom) VALUES (?)');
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

            // Vérifier si la catégorie existe
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
            $stmt->execute([$data['id']]);
            if ($stmt->fetchColumn() == 0) {
                throw new Exception('Catégorie non trouvée');
            }

            $stmt = $pdo->prepare('UPDATE categories SET nom = ? WHERE id = ?');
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
            
            // Vérifier si la catégorie est utilisée par des produits
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM produits WHERE categorie_id = ?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception('Cette catégorie est utilisée par des produits et ne peut pas être supprimée');
            }

            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
} 