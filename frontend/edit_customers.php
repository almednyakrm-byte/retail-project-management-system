**edit_customers.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get customer ID from URL
$id = $_GET['id'];

// Fetch customer data from backend
$data = json_decode(file_get_contents('../backend/customers.php?id=' . $id), true);

// Check if customer data exists
if (empty($data)) {
    echo 'Customer not found';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
    </style>
</head>
<body>
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h2 class="text-lg font-bold text-amber-500 mb-4">Edit Customer</h2>
        <form id="edit-customer-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500" value="<?= $data['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500" value="<?= $data['email'] ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500" value="<?= $data['phone'] ?>">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-customer-form').submit(function(e) {
                e.preventDefault();

                var formData = $(this).serialize();

                $.ajax({
                    type: 'PUT',
                    url: '../backend/customers.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_customers.php';
                        } else {
                            alert('Error updating customer');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**customers.php (backend)**

<?php
// Check if customer ID is set
if (isset($_GET['id'])) {
    // Connect to database
    $conn = new PDO('mysql:host=localhost;dbname=your_database', 'your_username', 'your_password');

    // Prepare query to fetch customer data
    $stmt = $conn->prepare('SELECT * FROM customers WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();

    // Fetch customer data
    $customer = $stmt->fetch();

    // Return customer data as JSON
    echo json_encode($customer);

    // Close database connection
    $conn = null;
} else {
    // Return error message if customer ID is not set
    echo 'Customer ID not set';
}