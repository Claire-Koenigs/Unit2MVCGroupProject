<?php include '../view/header.php'; ?>
<?php include '../view/navigation.php'; ?>

<h1>Edit Product</h1>

<form action="actions.php" method="post">
    <input type="hidden" name="action" value="update_product">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>">
    <br>

    <label>Price:</label>
    <input type="text" name="price" value="<?php echo $product['price']; ?>">
    <br>

    <label>Quantity:</label>
    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>">
    <br>

    <label>Description:</label>
    <input type="text" name="description" value="<?php echo htmlspecialchars($product['description']); ?>">
    <br>

    <label>Category:</label>
    <select name="category_id">
        <?php foreach ($categories as $category) : ?>
            <option value="<?php echo $category['category_id']; ?>"
                <?php
                if ($category['category_id'] == $product['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($category['category_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <input type="submit" value="Save Changes">
</form>
<?php include '../view/footer.php'; ?>