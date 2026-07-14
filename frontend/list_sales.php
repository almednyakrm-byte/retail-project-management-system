**list_sales.php**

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
    <title>Sales Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .amber-500 {
            background-color: #FFC107;
        }
        .orange-500 {
            background-color: #FF9800;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-lg font-bold">Home</a>
                <div class="flex items-center">
                    <p class="text-gray-600 mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                    <a href="logout.php" class="text-orange-500 hover:text-orange-700">Logout</a>
                </div>
            </nav>
        </header>
        <main class="p-4">
            <h1 class="text-2xl font-bold mb-4">Sales Management</h1>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">
                    <a href="create_sales.php">Add New Item</a>
                </button>
                <div class="flex items-center">
                    <input type="search" id="search" class="w-full p-2 mr-2" placeholder="Search...">
                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" id="search-btn">Search</button>
                </div>
            </div>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 p-2">ID</th>
                        <th class="border border-gray-400 p-2">Name</th>
                        <th class="border border-gray-400 p-2">Action</th>
                    </tr>
                </thead>
                <tbody id="sales-list">
                    <?php
                    // Fetch sales data from backend
                    $sales = json_decode(file_get_contents('../backend/sales.php'), true);
                    foreach ($sales as $sale) {
                        ?>
                        <tr>
                            <td class="border border-gray-400 p-2"><?php echo $sale['id']; ?></td>
                            <td class="border border-gray-400 p-2"><?php echo $sale['name']; ?></td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_sales.php?id=<?php echo $sale['id']; ?>" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteSale(<?php echo $sale['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const salesList = document.getElementById('sales-list');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const sales = JSON.parse(localStorage.getItem('sales'));

            salesList.innerHTML = '';
            sales.forEach((sale) => {
                if (sale.name.toLowerCase().includes(searchQuery)) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-400 p-2">${sale.id}</td>
                        <td class="border border-gray-400 p-2">${sale.name}</td>
                        <td class="border border-gray-400 p-2">
                            <a href="edit_sales.php?id=${sale.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteSale(${sale.id})">Delete</button>
                        </td>
                    `;
                    salesList.appendChild(row);
                }
            });
        });

        // Delete sale functionality
        function deleteSale(id) {
            fetch('../backend/sales.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    alert('Sale deleted successfully!');
                    window.location.reload();
                } else {
                    alert('Error deleting sale!');
                }
            })
            .catch((error) => console.error(error));
        }
    </script>
</body>
</html>

**Note:** This code assumes that you have a `sales.php` file in the `../backend/` directory that returns a JSON array of sales data. You will need to modify the `fetch` URL and the data structure to match your backend API. Additionally, you will need to implement the `deleteSale` functionality in your backend API.