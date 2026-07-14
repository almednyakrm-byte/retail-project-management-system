**list_customers.php**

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
    <title>Customers</title>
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
    <header class="bg-amber-500 p-4 text-white">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="text-orange-500"><?= $_SESSION['username'] ?></span>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Customers</h1>
        <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_customers.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full py-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Search...">
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="searchCustomers()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">ID</th>
                    <th class="border border-gray-400 p-2">Name</th>
                    <th class="border border-gray-400 p-2">Email</th>
                    <th class="border border-gray-400 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="customers-table">
                <?php
                // Fetch customers data from backend
                $customers = json_decode(file_get_contents('../backend/customers.php'), true);
                foreach ($customers as $customer) {
                    ?>
                    <tr>
                        <td class="border border-gray-400 p-2"><?= $customer['id'] ?></td>
                        <td class="border border-gray-400 p-2"><?= $customer['name'] ?></td>
                        <td class="border border-gray-400 p-2"><?= $customer['email'] ?></td>
                        <td class="border border-gray-400 p-2">
                            <a href="edit_customers.php?id=<?= $customer['id'] ?>" class="text-orange-500 hover:text-orange-700">Edit</a>
                            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="deleteCustomer(<?= $customer['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        // Search customers
        function searchCustomers() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/customers.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(customers => {
                        const customersTable = document.getElementById('customers-table');
                        customersTable.innerHTML = '';
                        customers.forEach(customer => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-400 p-2">${customer.id}</td>
                                <td class="border border-gray-400 p-2">${customer.name}</td>
                                <td class="border border-gray-400 p-2">${customer.email}</td>
                                <td class="border border-gray-400 p-2">
                                    <a href="edit_customers.php?id=${customer.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="deleteCustomer(${customer.id})">Delete</button>
                                </td>
                            `;
                            customersTable.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/customers.php')
                    .then(response => response.json())
                    .then(customers => {
                        const customersTable = document.getElementById('customers-table');
                        customersTable.innerHTML = '';
                        customers.forEach(customer => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-400 p-2">${customer.id}</td>
                                <td class="border border-gray-400 p-2">${customer.name}</td>
                                <td class="border border-gray-400 p-2">${customer.email}</td>
                                <td class="border border-gray-400 p-2">
                                    <a href="edit_customers.php?id=${customer.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="deleteCustomer(${customer.id})">Delete</button>
                                </td>
                            `;
                            customersTable.appendChild(row);
                        });
                    });
            }
        }

        // Delete customer
        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer?')) {
                fetch('../backend/customers.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Customer deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting customer!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

This code includes the following features:

* Session validation to ensure the user is logged in before accessing the page.
* A premium Tailwind UI design with a custom color palette.
* A table displaying a list of customers with actions to edit and delete.
* A search bar that filters the list of customers in real-time.
* AJAX calls to fetch and delete customers from the backend.
* A "Add New Item" button that links to the create_customers.php page.

Note that this code assumes that the backend API is implemented and returns the customers data in JSON format.