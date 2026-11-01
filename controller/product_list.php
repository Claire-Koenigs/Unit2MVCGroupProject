<?php include '../view/header.php'; ?>
<main>
    <?php include '../view/navigation.php'; ?>
    <h1>Products</h1>
    <section>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Description</th>
                <th>Category</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            <?php foreach ($products as $product) : ?>
            <tr>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td><?php echo $product['quantity']; ?></td>
                <td><?php echo $product['description']; ?></td>
                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                <td><form action="actions.php" method="post">
                    <input type="hidden" name="action"
                           value="delete_product">
                    <input type="hidden" name="productid"
                           value="<?php echo $product['product_id']; ?>">
                    <input type="hidden" name="categoryid"
                           value="<?php echo $product['category_id']; ?>">
                    <input type="submit" value="Delete"></form>
                </td>
                <td><form action="actions.php" method="get">
                    <input type="hidden" name="action" value="edit_product_form">
                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                    <input type="submit" value="Edit"></form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><a href="?action=add_product_form" class="button">Add Product</a></p>
    </section>
</main>
<?php include '../view/footer.php'; ?>