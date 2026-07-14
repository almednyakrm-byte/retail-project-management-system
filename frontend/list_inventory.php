**list_inventory.php**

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
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-amber-500 {
            background-color: #FFC107;
        }
        .text-orange-500 {
            color: #FF9800;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-amber-500 py-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-orange-500 hover:text-orange-700">Back to Index</a>
            <div class="flex items-center">
                <p class="text-orange-500">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-orange-500 hover:text-orange-700">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl text-orange-500">Inventory Management</h1>
        <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_inventory.php'">Add New Item</button>
        <div class="flex justify-between mt-4">
            <input type="search" id="search" class="w-full p-2 border border-gray-400 rounded" placeholder="Search...">
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="searchInventory()">Search</button>
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Quantity</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="inventory-list">
                <?php
                // Fetch inventory records from backend
                $response = file_get_contents('../backend/inventory.php');
                $inventory = json_decode($response, true);
                foreach ($inventory as $item) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $item['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $item['name']; ?></td>
                        <td class="px-4 py-2"><?php echo $item['quantity']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_inventory.php?id=<?php echo $item['id']; ?>" class="text-orange-500 hover:text-orange-700">Edit</a>
                            <button class="text-orange-500 hover:text-orange-700" onclick="deleteInventory(<?php echo $item['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        function searchInventory() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/inventory.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const inventoryList = document.getElementById('inventory-list');
                    inventoryList.innerHTML = '';
                    data.forEach(item => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2">${item.id}</td>
                            <td class="px-4 py-2">${item.name}</td>
                            <td class="px-4 py-2">${item.quantity}</td>
                            <td class="px-4 py-2">
                                <a href="edit_inventory.php?id=${item.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                <button class="text-orange-500 hover:text-orange-700" onclick="deleteInventory(${item.id})">Delete</button>
                            </td>
                        `;
                        inventoryList.appendChild(row);
                    });
                });
        }

        function deleteInventory(id) {
            if (confirm('Are you sure you want to delete this item?')) {
                fetch('../backend/inventory.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Item deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting item!');
                    }
                });
            }
        }
    </script>
</body>
</html>

**Note:** This code assumes that the backend API is already set up to handle GET and DELETE requests for inventory records. The `../backend/inventory.php` file should return a JSON response containing the inventory records. The `../backend/inventory.php` file should also handle DELETE requests to delete inventory records.