<?php include '../view/header.php'; ?>
<main>
    <h1>Add Product</h1>
    <div class="form">
    <form action="actions.php" method="post" id="add_product_form">
        <label>Name:</label>
        <input type="text" name="name" />
        <br>

        <label>Price:</label>
        <input type="text" name="price" />
        <br>

        <label>Quantity:</label>
        <input type="text" name="quantity" />
        <br>

        <label>Description:</label>
        <input type="text" name="description" />
        <br>

        <input type="hidden" name="action" value="add_product">
        <label>Category:</label>
        <select name="categoryid">
        <?php foreach ($categories as $category) : ?>
            <option value="<?php echo $category['category_id']; ?>">
                <?php echo $category['category_name']; ?>
            </option>
        <?php endforeach; ?>
        </select>
        <br>

        <label>&nbsp;</label>
        <input type="submit" value="Add Product" />
        <br>
    </form>
    </div>
    <p><a href="actions.php" method="post" id="list_products" class="button">Cancel</a></p>
</main>
<?php include '../view/footer.php'; ?>