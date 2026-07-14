**edit_sales.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get sales ID from URL
$sales_id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/sales.php?id=' . $sales_id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Set form data
$form_data = [
    'sales_id' => $sales_id,
    'sales_date' => $data['sales_date'],
    'customer_name' => $data['customer_name'],
    'product_name' => $data['product_name'],
    'quantity' => $data['quantity'],
    'price' => $data['price'],
    'total' => $data['total'],
];

// JavaScript code to populate form fields
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .amber-500 {
            background-color: #ffc107;
        }
        .orange-500 {
            background-color: #ff9800;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Sales</h1>
        <form id="edit-sales-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="sales_date" class="block text-gray-700 text-sm font-bold mb-2">Sales Date:</label>
                <input type="date" id="sales_date" name="sales_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['sales_date']; ?>">
            </div>
            <div class="mb-4">
                <label for="customer_name" class="block text-gray-700 text-sm font-bold mb-2">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['customer_name']; ?>">
            </div>
            <div class="mb-4">
                <label for="product_name" class="block text-gray-700 text-sm font-bold mb-2">Product Name:</label>
                <input type="text" id="product_name" name="product_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['product_name']; ?>">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Quantity:</label>
                <input type="number" id="quantity" name="quantity" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['quantity']; ?>">
            </div>
            <div class="mb-4">
                <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Price:</label>
                <input type="number" id="price" name="price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['price']; ?>">
            </div>
            <div class="mb-4">
                <label for="total" class="block text-gray-700 text-sm font-bold mb-2">Total:</label>
                <input type="number" id="total" name="total" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $form_data['total']; ?>">
            </div>
            <button type="submit" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">Update Sales</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Populate form fields
            $.ajax({
                type: 'GET',
                url: '../backend/sales.php?id=<?php echo $sales_id; ?>',
                success: function(data) {
                    var formData = JSON.parse(data);
                    $('#edit-sales-form input[name="sales_date"]').val(formData.sales_date);
                    $('#edit-sales-form input[name="customer_name"]').val(formData.customer_name);
                    $('#edit-sales-form input[name="product_name"]').val(formData.product_name);
                    $('#edit-sales-form input[name="quantity"]').val(formData.quantity);
                    $('#edit-sales-form input[name="price"]').val(formData.price);
                    $('#edit-sales-form input[name="total"]').val(formData.total);
                }
            });

            // Update sales on form submission
            $('#edit-sales-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/sales.php',
                    data: formData,
                    success: function() {
                        window.location.href = 'list_sales.php';
                    }
                });
            });
        });
    </script>
</body>
</html>

**sales.php (backend)**

<?php
// Get sales ID from URL
$sales_id = $_GET['id'];

// Fetch existing record details from database
// Replace with your actual database query
$result = mysqli_query($conn, "SELECT * FROM sales WHERE id = '$sales_id'");

// Return JSON data
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode($row);
} else {
    echo json_encode([]);
}
?>

Note: This code assumes you have a `sales` table in your database with columns `id`, `sales_date`, `customer_name`, `product_name`, `quantity`, `price`, and `total`. You should replace the database query in `sales.php` with your actual query. Additionally, this code does not include any error handling or security measures, which you should add in a production environment.