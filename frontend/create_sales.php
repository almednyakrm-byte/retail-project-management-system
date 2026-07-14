**create_sales.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8">
        <h2 class="text-lg font-bold text-amber-500 mb-4">Create New Sales Record</h2>
        <form id="create-sales-form">
            <div class="mb-4">
                <label for="customer_name" class="block text-sm font-bold text-gray-700">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="product_name" class="block text-sm font-bold text-gray-700">Product Name:</label>
                <input type="text" id="product_name" name="product_name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-sm font-bold text-gray-700">Quantity:</label>
                <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-bold text-gray-700">Price:</label>
                <input type="number" id="price" name="price" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm font-bold text-gray-700">Date:</label>
                <input type="date" id="date" name="date" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Create Sales Record</button>
        </form>
    </div>
</div>

<?php
// Include footer
require_once 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-sales-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/sales.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_sales.php';
                    } else {
                        alert('Error creating sales record');
                    }
                }
            });
        });
    });
</script>


**sales.php (backend)**

<?php
// Database connection
require_once 'db.php';

// Check if form data is submitted
if (isset($_POST['customer_name']) && isset($_POST['product_name']) && isset($_POST['quantity']) && isset($_POST['price']) && isset($_POST['date'])) {
    // Insert data into database
    $customer_name = $_POST['customer_name'];
    $product_name = $_POST['product_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $date = $_POST['date'];

    $query = "INSERT INTO sales (customer_name, product_name, quantity, price, date) VALUES ('$customer_name', '$product_name', '$quantity', '$price', '$date')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating sales record';
    }
}
?>