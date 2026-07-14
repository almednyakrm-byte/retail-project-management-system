**list_products.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-amber-500 {
            background-color: #ffc107;
        }
        .bg-orange-500 {
            background-color: #ff9800;
        }
        .text-amber-500 {
            color: #ffc107;
        }
        .text-orange-500 {
            color: #ff9800;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 mt-4 bg-white rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-lg font-bold text-orange-500">Back to Dashboard</a>
            <div class="flex items-center">
                <p class="text-lg font-bold text-amber-500 mr-2">Hello, <?= $_SESSION['username'] ?></p>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
            </div>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-amber-500">Products</h2>
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_products.php'">Add New Item</button>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500" placeholder="Search...">
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="searchProducts()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="px-4 py-2 border border-gray-400">ID</th>
                    <th class="px-4 py-2 border border-gray-400">Name</th>
                    <th class="px-4 py-2 border border-gray-400">Description</th>
                    <th class="px-4 py-2 border border-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody id="products-list">
                <?php
                // Fetch products from backend
                $products = fetchProducts();
                foreach ($products as $product) {
                    ?>
                    <tr>
                        <td class="px-4 py-2 border border-gray-400"><?= $product['id'] ?></td>
                        <td class="px-4 py-2 border border-gray-400"><?= $product['name'] ?></td>
                        <td class="px-4 py-2 border border-gray-400"><?= $product['description'] ?></td>
                        <td class="px-4 py-2 border border-gray-400">
                            <a href="edit_products.php?id=<?= $product['id'] ?>" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(<?= $product['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchProducts() {
            const searchInput = document.getElementById('search');
            const searchValue = searchInput.value.trim();
            if (searchValue !== '') {
                fetch('../backend/products.php?search=' + searchValue)
                    .then(response => response.json())
                    .then(data => {
                        const productsList = document.getElementById('products-list');
                        productsList.innerHTML = '';
                        data.forEach(product => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2 border border-gray-400">${product.id}</td>
                                <td class="px-4 py-2 border border-gray-400">${product.name}</td>
                                <td class="px-4 py-2 border border-gray-400">${product.description}</td>
                                <td class="px-4 py-2 border border-gray-400">
                                    <a href="edit_products.php?id=${product.id}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(${product.id})">Delete</button>
                                </td>
                            `;
                            productsList.appendChild(row);
                        });
                    });
            } else {
                fetchProducts();
            }
        }

        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                fetch('../backend/products.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product deleted successfully!');
                        searchProducts();
                    } else {
                        alert('Error deleting product!');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        function fetchProducts() {
            fetch('../backend/products.php')
                .then(response => response.json())
                .then(data => {
                    const productsList = document.getElementById('products-list');
                    productsList.innerHTML = '';
                    data.forEach(product => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2 border border-gray-400">${product.id}</td>
                            <td class="px-4 py-2 border border-gray-400">${product.name}</td>
                            <td class="px-4 py-2 border border-gray-400">${product.description}</td>
                            <td class="px-4 py-2 border border-gray-400">
                                <a href="edit_products.php?id=${product.id}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(${product.id})">Delete</button>
                            </td>
                        `;
                        productsList.appendChild(row);
                    });
                });
        }

        fetchProducts();
    </script>
</body>
</html>


**products.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products";
}

// Fetch products
$result = $conn->query($query);
$products = array();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Output products in JSON format
header('Content-Type: application/json');
echo json_encode($products);

// Delete product
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_POST['id'];
    $query = "DELETE FROM products WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

// Close database connection
$conn->close();
?>

Note: This is a basic implementation and you should adjust it according to your specific requirements and database schema. Also, make sure to replace the placeholders with your actual database credentials and table names.