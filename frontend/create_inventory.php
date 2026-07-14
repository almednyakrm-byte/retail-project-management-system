**create_inventory.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'nav.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold text-amber-500 mb-4">Create New Inventory</h2>
        <form id="create-inventory-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name:</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Inventory Name">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Description:</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Inventory Description"></textarea>
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-sm font-bold text-gray-700 mb-2">Quantity:</label>
                <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Inventory Quantity">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Create Inventory</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-inventory-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/inventory.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_inventory.php';
                    } else {
                        alert('Error creating inventory');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**Note:** This code assumes you have jQuery and Bootstrap installed. You may need to adjust the CSS classes and JavaScript code to match your specific Tailwind UI setup.

**Also:** This code does not include any validation or error handling for the form data. You should add this in a production environment to prevent security vulnerabilities.