<!-- admin-form.php -->

<?php include 'partials/header.php'; ?>

<section class="admin-form">
    <div class="container">
        <h2>Add New Tiffin</h2>
        <form action="../process_admin_form.php" method="POST" enctype="multipart/form-data">
            <!-- Tiffin Information -->
            <label for="tiffin_name">Tiffin Name:</label>
            <input type="text" id="tiffin_name" name="tiffin_name" required>

            <!-- Tiffin Description -->
            <label for="tiffin_description">Tiffin Description:</label>
            <textarea id="tiffin_description" name="tiffin_description" required></textarea>

            <!-- Tiffin Items -->
            <h3>Tiffin Items</h3>
            <table class="new123">
                <thead>
                    <tr>
                        <th>SR.NO</th>
                        <th>Item</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody id="items-container">
                    <!-- Item rows will be dynamically added here -->
                </tbody>
            </table>

            <button type="button" id="add-item" class="btn">Add Item</button>

            <!-- Clear Last Item Button -->
            <button type="button" id="clear-last-item" class="btn">Clear Last Item</button>

            <!-- Image Input for Tiffin -->
            <label for="tiffin_image">Tiffin Image:</label>
            <input type="file" id="tiffin_image" name="tiffin_image" accept="image/*" required>

            <!-- Tiffin Price -->
            <label for="tiffin_price">Tiffin Price:</label>
            <input type="number" id="tiffin_price" name="tiffin_price" required>
            <label for="tiffin_style">Tiffin Style:</label>
<select id="tiffin_style" name="tiffin_style" required>
    <option value="1">Master Tiffin box</option>
    <option value="2">Regular</option>
</select>

            <button type="submit" class="btn">Submit</button>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemsContainer = document.getElementById('items-container');
        const addItemButton = document.getElementById('add-item');
        const clearLastItemButton = document.getElementById('clear-last-item');

        let itemCount = 0;

        addItemButton.addEventListener('click', function () {
            itemCount++;

            const newItem = document.createElement('tr');
            newItem.innerHTML = `
                <td>${itemCount}</td>
                <td>
                    <label for="item_${itemCount}">Item ${itemCount}:</label>
                    <input type="text" id="item_${itemCount}" name="items[]" required>
                </td>
                <td>
                    <label for="quantity_${itemCount}">Quantity:</label>
                    <input type="number" id="quantity_${itemCount}" name="quantities[]" required>
                </td>
            `;

            itemsContainer.appendChild(newItem);
        });

        clearLastItemButton.addEventListener('click', function () {
            const lastItem = itemsContainer.lastElementChild;
            if (lastItem) {
                itemsContainer.removeChild(lastItem);
                itemCount--;
            }
        });
    });
</script>
