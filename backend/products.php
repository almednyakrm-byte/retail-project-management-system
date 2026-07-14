<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$authStatus = $_SESSION['authStatus'];

// Check if user is logged in and authorized
if (!$authStatus) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $params = array();
    if (isset($_GET['id'])) {
        $params['id'] = intval($_GET['id']);
    }
    if (isset($_GET['name'])) {
        $params['name'] = $_GET['name'];
    }
    if (isset($_GET['category'])) {
        $params['category'] = $_GET['category'];
    }

    // Prepare SQL query
    $sql = 'SELECT * FROM products';
    $params = array_filter($params);
    if (!empty($params)) {
        $sql .= ' WHERE ';
        $conditions = array();
        foreach ($params as $key => $value) {
            $conditions[] = "$key = :$key";
        }
        $sql .= implode(' AND ', $conditions);
    }

    try {
        // Execute query using PDO Prepared Statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($products);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    $requiredFields = array('name', 'category', 'price');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Prepare SQL query
    $sql = 'INSERT INTO products (name, category, price) VALUES (:name, :category, :price)';
    try {
        // Execute query using PDO Prepared Statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Product created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input data
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    $requiredFields = array('id', 'name', 'category', 'price');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $sql = 'UPDATE products SET name = :name, category = :category, price = :price WHERE id = :id';
    try {
        // Execute query using PDO Prepared Statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Product updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input data
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    $requiredFields = array('id');
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $sql = 'DELETE FROM products WHERE id = :id';
    try {
        // Execute query using PDO Prepared Statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Product deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}