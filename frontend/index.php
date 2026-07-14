<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مشاريع بيع بالتجزئة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-orange-500">نظام إدارة مشاريع بيع بالتجزئة</h1>
            <button class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-orange-500">مرحباً بكم</h2>
            <p>نظام إدارة مشاريع بيع بالتجزئة</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-orange-500">إحصائيات عامة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-orange-500">نسب مبيعات</h3>
                    <p id="sales-percentage"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-orange-500">تخزين</h3>
                    <p id="inventory-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-orange-500">تسليم</h3>
                    <p id="delivery-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-orange-500">إجمالي المبيعات</h3>
                    <p id="total-sales"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-orange-500">روابط سريعة</h2>
            <ul class="list-none p-0 mb-0">
                <li class="mb-2">
                    <a href="products.php" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">إدارة المنتجات</a>
                </li>
                <li class="mb-2">
                    <a href="sales.php" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">إدارة المبيعات</a>
                </li>
                <li class="mb-2">
                    <a href="inventory.php" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">إدارة التخزين</a>
                </li>
                <li class="mb-2">
                    <a href="customers.php" class="bg-amber-500 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded">إدارة العملاء</a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('/api/stats')
            .then(response => {
                document.getElementById('sales-percentage').innerText = response.data.salesPercentage + '%';
                document.getElementById('inventory-count').innerText = response.data.inventoryCount;
                document.getElementById('delivery-count').innerText = response.data.deliveryCount;
                document.getElementById('total-sales').innerText = response.data.totalSales;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and Axios for making API calls to fetch stats dynamically. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are displayed using dynamic API calls.

Please note that you need to replace `/api/stats` with your actual API endpoint URL. Also, make sure to create a `logout.php` file to handle user logout functionality.

Also, make sure to create a backend API to handle the stats data, for example:


// stats.php
<?php
header('Content-Type: application/json');

// Assuming you have a database connection
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Query to fetch stats data
$query = "SELECT sales_percentage, inventory_count, delivery_count, total_sales FROM stats";

$result = mysqli_query($conn, $query);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

mysqli_close($conn);

echo json_encode($data);
?>


This is a basic example and you should modify it according to your actual database schema and API requirements.