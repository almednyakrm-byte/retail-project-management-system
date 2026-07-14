**edit_products.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get product ID from URL
$id = $_GET['id'];

// Fetch product details via AJAX
$js = "
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: '../backend/products.php?id=" . $id . "',
            success: function(data) {
                $('#product_name').val(data.product_name);
                $('#product_description').val(data.product_description);
                $('#product_price').val(data.product_price);
            }
        });
    });
";

// Include JavaScript code
echo "<script>$js</script>";

// Include Tailwind CSS and JavaScript
echo "<link href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css' rel='stylesheet'>";
echo "<script src='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js'></script>";

// Form HTML
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-amber-500 mb-4">Edit Product</h2>
    <form id="edit-product-form" class="space-y-4">
        <div>
            <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name:</label>
            <input type="text" id="product_name" name="product_name" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500">
        </div>
        <div>
            <label for="product_description" class="block text-sm font-medium text-gray-700">Product Description:</label>
            <textarea id="product_description" name="product_description" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500"></textarea>
        </div>
        <div>
            <label for="product_price" class="block text-sm font-medium text-gray-700">Product Price:</label>
            <input type="number" id="product_price" name="product_price" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-orange-500 focus:border-orange-500">
        </div>
        <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Update Product</button>
    </form>
</div>

<script>
    // Submit form via AJAX
    $(document).ready(function() {
        $('#edit-product-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/products.php',
                data: $(this).serialize() + '&id=' + <?php echo $id; ?>,
                success: function(data) {
                    if (data === 'success') {
                        window.location.href = 'list_products.php';
                    } else {
                        alert('Error updating product');
                    }
                }
            });
        });
    });
</script>


**products.php (backend)**

<?php
// Check if product ID is set
if (!isset($_GET['id'])) {
    die('Invalid product ID');
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();

// Fetch product details
$product = $result->fetch_assoc();

// Close connection
$conn->close();

// Output product details
echo json_encode($product);
?>


**products.php (backend, PUT request)**

<?php
// Check if product ID is set
if (!isset($_GET['id'])) {
    die('Invalid product ID');
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get product details
$stmt = $conn->prepare("UPDATE products SET product_name = ?, product_description = ?, product_price = ? WHERE id = ?");
$stmt->bind_param("ssdi", $_POST['product_name'], $_POST['product_description'], $_POST['product_price'], $_GET['id']);
$stmt->execute();

// Check if update was successful
if ($stmt->affected_rows > 0) {
    echo 'success';
} else {
    echo 'Error updating product';
}

// Close connection
$conn->close();
?>