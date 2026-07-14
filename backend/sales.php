<?php

// Import required database functions
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// If no JSON data, use POST data
if (empty($inputData)) {
    $inputData = $_POST;
}

// Define database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define routes for CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // GET all sales
        if (isset($_GET['id'])) {
            // GET single sale by ID
            $stmt = $db->prepare('SELECT * FROM sales WHERE id = :id');
            $stmt->bindParam(':id', $_GET['id']);
            $stmt->execute();
            $sale = $stmt->fetch();
            if ($sale) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($sale);
            } else {
                http_response_code(404);
                echo json_encode(array('error' => 'Sale not found'));
            }
        } else {
            // GET all sales
            $stmt = $db->prepare('SELECT * FROM sales');
            $stmt->execute();
            $sales = $stmt->fetchAll();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($sales);
        }
        break;
    case 'POST':
        // Create new sale
        if (isset($inputData['name']) && isset($inputData['amount'])) {
            // Validate and sanitize input data
            $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
            $amount = filter_var($inputData['amount'], FILTER_VALIDATE_FLOAT);
            if ($amount !== false) {
                // Insert new sale into database
                $stmt = $db->prepare('INSERT INTO sales (name, amount) VALUES (:name, :amount)');
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':amount', $amount);
                $stmt->execute();
                http_response_code(201);
                header('Content-Type: application/json');
                echo json_encode(array('message' => 'Sale created successfully'));
            } else {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid amount'));
            }
        } else {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required fields'));
        }
        break;
    case 'PUT':
        // Update existing sale
        if (isset($_GET['id']) && isset($inputData['name']) && isset($inputData['amount'])) {
            // Validate and sanitize input data
            $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
            $amount = filter_var($inputData['amount'], FILTER_VALIDATE_FLOAT);
            if ($amount !== false) {
                // Check if user is admin
                if ($_SESSION['role'] !== 'admin') {
                    http_response_code(403);
                    echo json_encode(array('error' => 'Forbidden'));
                    exit;
                }
                // Update sale in database
                $stmt = $db->prepare('UPDATE sales SET name = :name, amount = :amount WHERE id = :id');
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':amount', $amount);
                $stmt->bindParam(':id', $_GET['id']);
                $stmt->execute();
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(array('message' => 'Sale updated successfully'));
            } else {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid amount'));
            }
        } else {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required fields'));
        }
        break;
    case 'DELETE':
        // Delete existing sale
        if (isset($_GET['id'])) {
            // Check if user is admin
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            // Delete sale from database
            $stmt = $db->prepare('DELETE FROM sales WHERE id = :id');
            $stmt->bindParam(':id', $_GET['id']);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Sale deleted successfully'));
        } else {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required fields'));
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
        break;
}

// Close database connection
$db = null;

?>