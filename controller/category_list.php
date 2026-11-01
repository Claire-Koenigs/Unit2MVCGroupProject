<?php include '../view/header.php'; ?>
<main>
    <?php include '../view/navigation.php'; ?>
    <h1>Categories</h1>
    <?php if (isset($error)) : ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>&nbsp;</th>
        </tr>        
         <?php foreach ($categories as $category) : ?>
            <tr>
                <td><?php echo $category["category_name"]; ?></td>
                <td><?php echo $category["category_description"]; ?></td>           
                <td>
                    <form action="actions.php" method="post">
                        <input type="hidden" name="action" value="delete_category">
                        <input type="hidden" name="categoryid" value="<?php echo $category['category_id']; ?>">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
         <?php endforeach; ?>
    </table>
    <p><a href="actions.php?action=add_category_form" class="button">Add Category</a></p>
</main>
<?php include '../view/footer.php'; ?>