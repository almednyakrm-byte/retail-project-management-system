<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'You are already logged in.']);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide both username and password.']);
        exit;
    }

    // Sanitize and validate the input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare the SQL query to select the user
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    // Fetch the user data
    $user = $stmt->fetch();

    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // If the password is correct, set the user's session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Return a JSON response indicating success
        echo json_encode(['status' => 'success', 'message' => 'You have been logged in successfully.']);
    } else {
        // If the password is incorrect, return an error message
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password.']);
    }
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide all required fields.']);
        exit;
    }

    // Sanitize and validate the input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

    // Check if the password and confirm password match
    if ($password !== $confirm_password) {
        echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
        exit;
    }

    // Hash the password using password_hash()
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert the new user
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->execute();

    // Return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'You have been registered successfully.']);
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log out the user
    session_destroy();

    // Return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'You have been logged out successfully.']);
}

// Handle the session status request
if (isset($_GET['action']) && $_GET['action'] == 'status') {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        // If the user is logged in, return a JSON response indicating success
        echo json_encode(['status' => 'success', 'message' => 'You are logged in.']);
    } else {
        // If the user is not logged in, return a JSON response indicating failure
        echo json_encode(['status' => 'error', 'message' => 'You are not logged in.']);
    }
}